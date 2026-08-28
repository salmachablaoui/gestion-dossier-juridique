<?php

namespace App\Services;

use App\Models\User;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\Honoraire;
use App\Models\Seance;
use App\Models\Avocat;
use App\Models\Client;

class NotificationService
{
    // ─── DOSSIERS ──────────────────────────────────────

    public function notifyDossierCreated(Dossier $dossier, User $creator)
    {
        $data = [
            'title' => 'Nouveau dossier cree',
            'message' => "Le dossier {$dossier->numero_dossier} - {$dossier->affaire} a ete cree par {$creator->name}.",
        ];
        $link = route('dossiers.show', $dossier);

        User::notifyAdmins('dossier_created', $data, $link);
        User::notifyScans('dossier_created', [
            'title' => 'Nouveau dossier cree',
            'message' => "Le dossier {$dossier->numero_dossier} - {$dossier->affaire} a ete cree.",
        ], route('scan.index'));
    }

    public function notifyDossierClosed(Dossier $dossier, User $user)
    {
        $data = [
            'title' => 'Dossier cloture',
            'message' => "Le dossier {$dossier->numero_dossier} - {$dossier->affaire} a ete cloture par {$user->name}.",
        ];
        $link = route('dossiers.show', $dossier);

        User::notifyAdmins('dossier_closed', $data, $link);
        User::notifyJuristes('dossier_closed', $data, $link);
    }

    // ─── DOCUMENTS ──────────────────────────────────────

    public function notifyDocumentToValidate(Document $document)
    {
        $data = [
            'title' => 'Document a valider',
            'message' => "Le document \"{$document->nom_fichier}\" du dossier {$document->dossier->numero_dossier} est en attente de validation.",
        ];
        $link = route('documents.index');

        User::notifyJuristes('document_to_validate', $data, $link);
    }

    public function notifyDocumentValidated(Document $document, User $juriste)
    {
        if ($document->scanne_par) {
            $scanner = User::find($document->scanne_par);
            if ($scanner) {
                $scanner->pushNotification('document_validated', [
                    'title' => 'Document valide',
                    'message' => "Le document \"{$document->nom_fichier}\" du dossier {$document->dossier->numero_dossier} a ete valide par {$juriste->name}.",
                ], route('scan.historique'));
            }
        }

        User::notifyAdmins('document_validated', [
            'title' => 'Document valide',
            'message' => "Le document \"{$document->nom_fichier}\" du dossier {$document->dossier->numero_dossier} a ete valide par {$juriste->name}.",
        ], route('documents.index'));
    }

    public function notifyDocumentRejected(Document $document, User $juriste, string $motif)
    {
        if ($document->scanne_par) {
            $scanner = User::find($document->scanne_par);
            if ($scanner) {
                $scanner->pushNotification('document_rejected', [
                    'title' => 'Document rejete',
                    'message' => "Le document \"{$document->nom_fichier}\" du dossier {$document->dossier->numero_dossier} a ete rejete. Motif : {$motif}",
                ], route('scan.historique'));
            }
        }

        User::notifyAdmins('document_rejected', [
            'title' => 'Document rejete',
            'message' => "Le document \"{$document->nom_fichier}\" du dossier {$document->dossier->numero_dossier} a ete rejete par {$juriste->name}. Motif : {$motif}",
        ], route('documents.index'));
    }

    public function notifyDocumentToScan(Document $document)
    {
        $data = [
            'title' => 'Nouveau document a scanner',
            'message' => "Un nouveau document de type {$document->type_document} a ete cree pour le dossier {$document->dossier->numero_dossier}.",
        ];
        $link = route('scan.documents', $document->dossier_id);

        User::notifyScans('document_to_scan', $data, $link);
    }

    // ─── HONORAIRES ──────────────────────────────────────

    public function notifyHonoraireCreated(Honoraire $honoraire)
    {
        $data = [
            'title' => 'Nouvel honoraire cree',
            'message' => "Un honoraire de {$honoraire->montant_total} DH a ete cree pour le dossier {$honoraire->dossier->numero_dossier}.",
        ];
        $link = route('honoraires.show', $honoraire);

        User::notifyAdmins('honoraire_created', $data, $link);
        User::notifyJuristes('honoraire_created', $data, $link);
    }

    public function notifyHonorairePaid(Honoraire $honoraire, float $montant, User $user)
    {
        $data = [
            'title' => 'Honoraire paye',
            'message' => "Un paiement de {$montant} DH a ete effectue pour le dossier {$honoraire->dossier->numero_dossier} par {$user->name}.",
        ];
        $link = route('honoraires.show', $honoraire);

        User::notifyAdmins('honoraire_paid', $data, $link);
    }

    public function notifyHonoraireUnpaid(Honoraire $honoraire)
    {
        $data = [
            'title' => 'Honoraire impaye',
            'message' => "Le dossier {$honoraire->dossier->numero_dossier} a des honoraires impayes : {$honoraire->reste_a_payer} DH.",
        ];
        $link = route('honoraires.show', $honoraire);

        User::notifyJuristes('honoraire_unpaid', $data, $link);
    }

    // ─── AVOCATS ──────────────────────────────────────

    public function notifyAvocatCreated(Avocat $avocat, User $creator)
    {
        $data = [
            'title' => 'Nouvel avocat ajoute',
            'message' => "L'avocat {$avocat->prenom} {$avocat->nom} a ete ajoute au systeme par {$creator->name}.",
        ];
        $link = route('admin.avocats.index');

        User::notifyJuristes('avocat_created', $data, $link);
    }

    // ─── CLIENTS ──────────────────────────────────────

    public function notifyClientCreated(Client $client, User $creator)
    {
        $data = [
            'title' => 'Nouveau client ajoute',
            'message' => "Le client {$client->nom_client} a ete ajoute au systeme par {$creator->name}.",
        ];
        $link = route('admin.clients.index');

        User::notifyJuristes('client_created', $data, $link);
    }

    // ─── SEANCES ──────────────────────────────────────

    public function notifySeanceCreated(Seance $seance)
    {
        $date = $seance->date_seance->format('d/m/Y');
        $heure = $seance->heure ?? 'heure non definie';

        $data = [
            'title' => 'Nouvelle seance programmee',
            'message' => "Une seance est programmee le {$date} a {$heure} pour le dossier {$seance->dossier->numero_dossier}.",
        ];
        $link = route('calendrier.index');

        User::notifyAdmins('seance_created', $data, $link);
        User::notifyJuristes('seance_created', $data, $link);
    }

    public function notifySeanceUpdated(Seance $seance, User $user)
    {
        $date = $seance->date_seance->format('d/m/Y');
        $heure = $seance->heure ?? 'heure non definie';

        $data = [
            'title' => 'Seance modifiee',
            'message' => "La seance du {$date} a {$heure} pour le dossier {$seance->dossier->numero_dossier} a ete modifiee par {$user->name}.",
        ];
        $link = route('calendrier.index');

        User::notifyAdmins('seance_updated', $data, $link);
        User::notifyJuristes('seance_updated', $data, $link);
    }
}