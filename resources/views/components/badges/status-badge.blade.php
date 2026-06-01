@props(['type' => 'statut', 'value' => 'en_cours'])

@php
    if($type === 'statut') {
        $classes = [
            'en_cours' => 'statut-encours',
            'suspendu' => 'statut-suspendu',
            'cloture' => 'statut-cloture'
        ];
        $labels = [
            'en_cours' => 'En cours',
            'suspendu' => 'Suspendu',
            'cloture' => 'Cloture'
        ];
        $badgeClass = $classes[$value] ?? 'statut-encours';
        $label = $labels[$value] ?? 'En cours';
    } 
    elseif($type === 'stade') {
        $classes = [
            'premiere_instance' => 'stade-premiere',
            'appel' => 'stade-appel',
            'cassation' => 'stade-cassation'
        ];
        $labels = [
            'premiere_instance' => 'Premiere instance',
            'appel' => 'Appel',
            'cassation' => 'Cassation'
        ];
        $badgeClass = $classes[$value] ?? 'stade-indefini';
        $label = $labels[$value] ?? 'Non defini';
    } 
    elseif($type === 'document') {
        $classes = [
            'valide' => 'badge-validated',
            'soumis' => 'badge-pending',
            'scanne' => 'badge-scanned',
            'rejete' => 'badge-rejected'
        ];
        $labels = [
            'valide' => 'Valide',
            'soumis' => 'En attente',
            'scanne' => 'Scanne',
            'rejete' => 'Rejete'
        ];
        $badgeClass = $classes[$value] ?? 'badge-pending';
        $label = $labels[$value] ?? 'En attente';
    }
    elseif($type === 'priorite') {
        $classes = [
            'basse' => 'priorite-basse',
            'moyenne' => 'priorite-moyenne',
            'haute' => 'priorite-haute',
            'urgente' => 'priorite-urgente'
        ];
        $labels = [
            'basse' => 'Basse',
            'moyenne' => 'Moyenne',
            'haute' => 'Haute',
            'urgente' => 'Urgente'
        ];
        $badgeClass = $classes[$value] ?? 'priorite-moyenne';
        $label = $labels[$value] ?? 'Moyenne';
    }
    elseif($type === 'paiement') {
        $classes = [
            'paye' => 'paiement-paye',
            'partiel' => 'paiement-partiel',
            'impaye' => 'paiement-impaye'
        ];
        $labels = [
            'paye' => 'Paye',
            'partiel' => 'Partiel',
            'impaye' => 'Impaye'
        ];
        $badgeClass = $classes[$value] ?? 'paiement-impaye';
        $label = $labels[$value] ?? 'Impaye';
    }
    else {
        $badgeClass = '';
        $label = $value;
    }
@endphp

<span class="badge {{ $badgeClass }}">{{ $label }}</span>