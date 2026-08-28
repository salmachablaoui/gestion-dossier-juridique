<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'data',
        'read_at',
        'link',
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markAsRead(): void
    {
        $this->update(['read_at' => now()]);
    }

    public function isRead(): bool
    {
        return !is_null($this->read_at);
    }

    public function getTypeLabel(): string
    {
        $labels = [
            'dossier_created' => 'Dossier',
            'dossier_closed' => 'Dossier',
            'document_to_validate' => 'Document',
            'document_validated' => 'Document',
            'document_rejected' => 'Document',
            'document_to_scan' => 'Document',
            'honoraire_created' => 'Honoraire',
            'honoraire_paid' => 'Honoraire',
            'honoraire_unpaid' => 'Honoraire',
            'avocat_created' => 'Avocat',
            'client_created' => 'Client',
            'seance_created' => 'Seance',
            'seance_updated' => 'Seance',
        ];

        return $labels[$this->type] ?? 'Information';
    }

    public function getIcon(): string
    {
        $icons = [
            'dossier_created' => 'folder-plus',
            'dossier_closed' => 'folder-check',
            'document_to_validate' => 'file-text',
            'document_validated' => 'check-circle',
            'document_rejected' => 'x-circle',
            'document_to_scan' => 'file-plus',
            'honoraire_created' => 'dollar-sign',
            'honoraire_paid' => 'credit-card',
            'honoraire_unpaid' => 'alert-circle',
            'avocat_created' => 'user-plus',
            'client_created' => 'users',
            'seance_created' => 'calendar',
            'seance_updated' => 'calendar-edit',
        ];

        return $icons[$this->type] ?? 'bell';
    }

    public function getBadgeClass(): string
    {
        $classes = [
            'dossier_created' => 'badge-dossier',
            'dossier_closed' => 'badge-dossier',
            'document_to_validate' => 'badge-document',
            'document_validated' => 'badge-validation',
            'document_rejected' => 'badge-rejet',
            'document_to_scan' => 'badge-document',
            'honoraire_created' => 'badge-info',
            'honoraire_paid' => 'badge-validation',
            'honoraire_unpaid' => 'badge-rejet',
            'avocat_created' => 'badge-info',
            'client_created' => 'badge-info',
            'seance_created' => 'badge-seance',
            'seance_updated' => 'badge-seance',
        ];

        return $classes[$this->type] ?? 'badge-info';
    }
}