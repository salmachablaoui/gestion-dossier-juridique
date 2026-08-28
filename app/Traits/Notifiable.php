<?php

namespace App\Traits;

use App\Models\Notification;

trait Notifiable
{
    /**
     * Récupère toutes les notifications métier de l'utilisateur
     */
    public function systemNotifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }

    /**
     * Récupère les notifications métier non lues
     */
    public function unreadSystemNotifications()
    {
        return $this->systemNotifications()->whereNull('read_at');
    }

    /**
     * Compte les notifications métier non lues
     */
    public function unreadSystemNotificationsCount(): int
    {
        return $this->unreadSystemNotifications()->count();
    }

    /**
     * Crée une notification métier pour l'utilisateur
     */
    public function pushNotification(string $type, array $data, ?string $link = null)
    {
        return $this->systemNotifications()->create([
            'type' => $type,
            'data' => $data,
            'link' => $link,
            'read_at' => null,
        ]);
    }

    /**
     * Notifie tous les administrateurs
     */
    public static function notifyAdmins(string $type, array $data, ?string $link = null): void
    {
        $admins = self::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->pushNotification($type, $data, $link);
        }
    }

    /**
     * Notifie tous les juristes
     */
    public static function notifyJuristes(string $type, array $data, ?string $link = null): void
    {
        $juristes = self::where('role', 'juriste')->get();
        foreach ($juristes as $juriste) {
            $juriste->pushNotification($type, $data, $link);
        }
    }

    /**
     * Notifie tous les responsables scan
     */
    public static function notifyScans(string $type, array $data, ?string $link = null): void
    {
        $scans = self::where('role', 'responsable_scan')->get();
        foreach ($scans as $scan) {
            $scan->pushNotification($type, $data, $link);
        }
    }

    /**
     * Notifie un rôle spécifique
     */
    public static function notifyRole(string $role, string $type, array $data, ?string $link = null): void
    {
        $users = self::where('role', $role)->get();
        foreach ($users as $user) {
            $user->pushNotification($type, $data, $link);
        }
    }
}