<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Honoraire extends Model
{
    use HasFactory;

    protected $table = 'honoraires';

    protected $fillable = [
        'dossier_id',
        'avocat_id',
        'montant_total',
        'montant_paye',
        'reste_a_payer',
        'statut',
        'date_limite',
        'notes',
        'montant_premiere_instance',
        'montant_appel',
        'montant_cassation',
        'paye_premiere_instance_t1',
        'paye_premiere_instance_t2',
        'paye_appel_t1',
        'paye_appel_t2',
        'paye_cassation_t1',
        'paye_cassation_t2',
        'statut_premiere_instance',
        'statut_appel',
        'statut_cassation',
    ];

    protected $casts = [
        'montant_total'                => 'decimal:2',
        'montant_paye'                 => 'decimal:2',
        'reste_a_payer'                => 'decimal:2',
        'montant_premiere_instance'    => 'decimal:2',
        'montant_appel'                => 'decimal:2',
        'montant_cassation'            => 'decimal:2',
        'paye_premiere_instance_t1'    => 'decimal:2',
        'paye_premiere_instance_t2'    => 'decimal:2',
        'paye_appel_t1'                => 'decimal:2',
        'paye_appel_t2'                => 'decimal:2',
        'paye_cassation_t1'            => 'decimal:2',
        'paye_cassation_t2'            => 'decimal:2',
        'date_limite'                  => 'date',
    ];

    // ─── Relations ───────────────────────────────────────────────────────────

    public function dossier()
    {
        return $this->belongsTo(Dossier::class);
    }

    public function avocat()
    {
        return $this->belongsTo(Avocat::class);
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    public function getPourcentagePayeAttribute(): int
    {
        if ($this->montant_total == 0) return 0;
        return (int) round(($this->montant_paye / $this->montant_total) * 100);
    }

    public function getStadeActuelAttribute(): string
    {
        if ($this->statut_cassation !== 'inactif') return 'cassation';
        if ($this->statut_appel !== 'inactif') return 'appel';
        return 'premiere_instance';
    }

    /**
     * Retourne le montant d'UNE tranche (T1 ou T2) pour un stade donné.
     *
     * Logique de stockage :
     *   montant_premiere_instance = montant_total        (ex: 20 000 DH)
     *   montant_appel             = montant_total * 50%  (ex: 10 000 DH)
     *   montant_cassation         = montant_total * 25%  (ex:  5 000 DH)
     *
     * T1 = T2 = montant_stade / 2, donc :
     *   PI  T1 = PI  T2 = 20 000 / 2 = 10 000 DH  (50% du total)
     *   App T1 = App T2 = 10 000 / 2 =  5 000 DH  (25% du total)
     *   Cas T1 = Cas T2 =  5 000 / 2 =  2 500 DH  (12.5% du total)
     */
    public function getMontantTranche(string $stade): float
    {
        $montantField = "montant_{$stade}";
        return round((float) $this->$montantField / 2, 2);
    }

    /**
     * La T2 est payable uniquement si ce stade est le stade ACTUEL
     * (pas de stade suivant activé) ET que la T1 est déjà payée.
     */
    public function isT2Payable(string $stade): bool
    {
        if ($this->getStadeActuelAttribute() !== $stade) return false;

        $montantTranche = $this->getMontantTranche($stade);
        $payeT1Field    = "paye_{$stade}_t1";
        $payeT2Field    = "paye_{$stade}_t2";

        if ((float) $this->$payeT1Field < $montantTranche) return false;
        if ((float) $this->$payeT2Field >= $montantTranche) return false;

        return true;
    }

    // ─── Calcul des montants ─────────────────────────────────────────────────

    /**
     * À la création : montant_premiere_instance = montant_total.
     * Appel et Cassation à 0, calculés dynamiquement à l'activation.
     */
    public function calculerMontantsParStade(): void
    {
        $this->montant_premiere_instance = round((float) $this->montant_total, 2);
        $this->montant_appel             = 0;
        $this->montant_cassation         = 0;
        $this->saveQuietly();
    }

    // ─── Activation des stades ───────────────────────────────────────────────

    /**
     * Active le stade suivant. La T2 du stade précédent est annulée.
     * Le montant du nouveau stade = montant_precedent / 2 (= T2 annulée).
     *
     * Exemple pour 20 000 DH :
     *   Appel activé    : montant_appel     = 20 000 / 2 = 10 000  (App T1=5000, App T2=5000)
     *   Cassation activé: montant_cassation = 10 000 / 2 =  5 000  (Cas T1=2500, Cas T2=2500)
     */
    public function activerStadeSuivant(string $stade): bool
    {
        $statutField = "statut_{$stade}";

        if (!isset($this->$statutField)) return false;
        if ($this->$statutField !== 'inactif') return false;

        $precedents = ['appel' => 'premiere_instance', 'cassation' => 'appel'];
        if (!isset($precedents[$stade])) return false;

        $precedent       = $precedents[$stade];
        $statutPrecedent = "statut_{$precedent}";

        if ($this->$statutPrecedent === 'inactif') return false;

        $montantPrecedentField   = "montant_{$precedent}";
        $montantNouveauField     = "montant_{$stade}";

        // montant nouveau stade = T2 annulée du précédent = montant_precedent / 2
        $this->$montantNouveauField = round((float) $this->$montantPrecedentField / 2, 2);
        $this->$statutField         = 'impaye';

        $this->saveQuietly();
        $this->recalculerTotal();

        return true;
    }

    // ─── Paiements ───────────────────────────────────────────────────────────

    /**
     * Paiement T1 = montant_stade / 2
     */
    public function payerT1(string $stade): float|false
    {
        $statutField = "statut_{$stade}";
        $payeField   = "paye_{$stade}_t1";

        if ($this->$statutField === 'inactif') return false;

        $montantTranche = $this->getMontantTranche($stade);

        if ((float) $this->$payeField >= $montantTranche) return false;

        $this->$payeField   = $montantTranche;
        $this->$statutField = 't1_paye';
        $this->recalculerTotal();

        return $montantTranche;
    }

    /**
     * Paiement T2 = montant_stade / 2
     * Bloqué si stade suivant activé (T2 annulée).
     */
    public function payerT2(string $stade): float|false
    {
        if (!$this->isT2Payable($stade)) return false;

        $statutField = "statut_{$stade}";
        $payeFieldT2 = "paye_{$stade}_t2";

        $montantTranche      = $this->getMontantTranche($stade);
        $this->$payeFieldT2  = $montantTranche;
        $this->$statutField  = 'paye';
        $this->recalculerTotal();

        return $montantTranche;
    }

    // ─── Recalcul global ─────────────────────────────────────────────────────

    public function recalculerTotal(): void
    {
        $this->montant_paye =
            (float) $this->paye_premiere_instance_t1 +
            (float) $this->paye_premiere_instance_t2 +
            (float) $this->paye_appel_t1 +
            (float) $this->paye_appel_t2 +
            (float) $this->paye_cassation_t1 +
            (float) $this->paye_cassation_t2;

        $totalDu = $this->calculerTotalDu();

        $this->reste_a_payer = max(0, $totalDu - $this->montant_paye);

        if ($this->reste_a_payer <= 0 && $this->montant_paye > 0) {
            $this->statut = 'paye';
        } elseif ($this->montant_paye > 0) {
            $this->statut = 'partiel';
        } else {
            $this->statut = 'impaye';
        }

        $this->saveQuietly();
    }

    /**
     * Total dû selon les stades activés — toujours = montant_total.
     *
     * PI seul     : PI_T1(50%) + PI_T2(50%)                         = 100%
     * Appel       : PI_T1(50%) + App_T1(25%) + App_T2(25%)          = 100%
     * Cassation   : PI_T1(50%) + App_T1(25%) + Cas_T1(12.5%) + Cas_T2(12.5%) = 100%
     */
    private function calculerTotalDu(): float
    {
        switch ($this->getStadeActuelAttribute()) {
            case 'premiere_instance':
                return (float) $this->montant_total;

            case 'appel':
                // PI_T1 + App_T1 + App_T2 = getMontantTranche(PI) + montant_appel
                return $this->getMontantTranche('premiere_instance')
                     + (float) $this->montant_appel;

            case 'cassation':
                // PI_T1 + App_T1 + Cas_T1 + Cas_T2
                return $this->getMontantTranche('premiere_instance')
                     + $this->getMontantTranche('appel')
                     + (float) $this->montant_cassation;

            default:
                return (float) $this->montant_total;
        }
    }

    // ─── Config pour les vues ────────────────────────────────────────────────

    /**
     * Retourne la config complète des stades pour les vues.
     * 'montant' = montant_stade stocké en DB (ex: 20000 pour PI)
     * La vue divise par 2 pour afficher T1 et T2 séparément.
     */
    public function getConfigStadesAttribute(): array
    {
        $stadeActuel   = $this->getStadeActuelAttribute();
        $pi_tranche    = $this->getMontantTranche('premiere_instance');
        $appel_tranche = $this->getMontantTranche('appel');
        $cass_tranche  = $this->getMontantTranche('cassation');

        return [
            'premiere_instance' => [
                'key'       => 'premiere_instance',
                'label'     => 'Première instance',
                'icon'      => 'fa-gavel',
                'montant'   => (float) $this->montant_premiere_instance,
                'paye_t1'   => (float) $this->paye_premiere_instance_t1,
                'paye_t2'   => (float) $this->paye_premiere_instance_t2,
                'statut'    => $this->statut_premiere_instance,
                'actif'     => true,
                'isCurrent' => $stadeActuel === 'premiere_instance',
                't1Payable' => $this->statut_premiere_instance !== 'inactif'
                            && (float) $this->paye_premiere_instance_t1 < $pi_tranche,
                't2Payable' => $this->isT2Payable('premiere_instance'),
                't2Annulee' => $stadeActuel !== 'premiere_instance'
                            && (float) $this->paye_premiere_instance_t2 < $pi_tranche,
            ],
            'appel' => [
                'key'       => 'appel',
                'label'     => 'Appel',
                'icon'      => 'fa-balance-scale',
                'montant'   => (float) $this->montant_appel,
                'paye_t1'   => (float) $this->paye_appel_t1,
                'paye_t2'   => (float) $this->paye_appel_t2,
                'statut'    => $this->statut_appel,
                'actif'     => $this->statut_appel !== 'inactif',
                'isCurrent' => $stadeActuel === 'appel',
                't1Payable' => $this->statut_appel !== 'inactif'
                            && (float) $this->paye_appel_t1 < $appel_tranche,
                't2Payable' => $this->isT2Payable('appel'),
                't2Annulee' => $this->statut_appel !== 'inactif'
                            && $stadeActuel === 'cassation'
                            && (float) $this->paye_appel_t2 < $appel_tranche,
            ],
            'cassation' => [
                'key'       => 'cassation',
                'label'     => 'Cassation',
                'icon'      => 'fa-landmark',
                'montant'   => (float) $this->montant_cassation,
                'paye_t1'   => (float) $this->paye_cassation_t1,
                'paye_t2'   => (float) $this->paye_cassation_t2,
                'statut'    => $this->statut_cassation,
                'actif'     => $this->statut_cassation !== 'inactif',
                'isCurrent' => $stadeActuel === 'cassation',
                't1Payable' => $this->statut_cassation !== 'inactif'
                            && (float) $this->paye_cassation_t1 < $cass_tranche,
                't2Payable' => $this->isT2Payable('cassation'),
                't2Annulee' => false,
            ],
        ];
    }
}