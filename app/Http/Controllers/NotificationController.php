<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        // Données statiques transformées en objets
        $notifications = $this->getStaticNotifications();
        
        // Filtre par type (lu/non lu)
        if ($request->get('type') === 'unread') {
            $notifications = $notifications->filter(function($notification) {
                return is_null($notification->read_at);
            });
        }
        
        $unreadCount = $this->getStaticNotifications()->filter(function($n) { 
            return is_null($n->read_at); 
        })->count();
        
        $totalCount = $notifications->count();
        
        // Pagination
        $perPage = 10;
        $currentPage = $request->get('page', 1);
        $currentItems = $notifications->slice(($currentPage - 1) * $perPage, $perPage);
        
        $notifications = new LengthAwarePaginator(
            $currentItems,
            $totalCount,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        
        return view('notifications.index', compact('notifications', 'unreadCount', 'totalCount'));
    }
    
    public function markAsRead($id)
    {
        return response()->json(['success' => true]);
    }
    
    public function markAllAsRead()
    {
        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues');
    }
    
    private function getStaticNotifications()
    {
        $user = Auth::user();
        $userName = $user->name;
        
        // Création d'objets stdClass au lieu de tableaux
        $notifications = [];
        
        $notif1 = new \stdClass();
        $notif1->id = 1;
        $notif1->title = 'Document en attente de validation';
        $notif1->message = 'Le document "Jugement N°123/2024" a été scanné et attend votre validation.';
        $notif1->type = 'document';
        $notif1->read_at = null;
        $notif1->created_at = now()->subMinutes(5);
        $notif1->data = [
            'type' => 'document',
            'title' => 'Document en attente de validation',
            'message' => 'Le document "Jugement N°123/2024" a été scanné et attend votre validation.'
        ];
        $notifications[] = $notif1;
        
        $notif2 = new \stdClass();
        $notif2->id = 2;
        $notif2->title = 'Nouveau dossier créé';
        $notif2->message = 'Un nouveau dossier "Affaire portuaire #456" a été créé dans votre espace.';
        $notif2->type = 'dossier';
        $notif2->read_at = null;
        $notif2->created_at = now()->subHours(2);
        $notif2->data = [
            'type' => 'dossier',
            'title' => 'Nouveau dossier créé',
            'message' => 'Un nouveau dossier "Affaire portuaire #456" a été créé dans votre espace.'
        ];
        $notifications[] = $notif2;
        
        $notif3 = new \stdClass();
        $notif3->id = 3;
        $notif3->title = 'Séance programmée';
        $notif3->message = 'Une séance est programmée pour le dossier DOSS-2024-001 le 15/05/2024 à 14h00.';
        $notif3->type = 'seance';
        $notif3->read_at = now()->subDays(1);
        $notif3->created_at = now()->subDays(1);
        $notif3->data = [
            'type' => 'seance',
            'title' => 'Séance programmée',
            'message' => 'Une séance est programmée pour le dossier DOSS-2024-001 le 15/05/2024 à 14h00.'
        ];
        $notifications[] = $notif3;
        
        $notif4 = new \stdClass();
        $notif4->id = 4;
        $notif4->title = 'Document validé';
        $notif4->message = 'Votre document "Requête" a été validé par le responsable juridique.';
        $notif4->type = 'validation';
        $notif4->read_at = now()->subDays(2);
        $notif4->created_at = now()->subDays(2);
        $notif4->data = [
            'type' => 'validation',
            'title' => 'Document validé',
            'message' => 'Votre document "Requête" a été validé par le responsable juridique.'
        ];
        $notifications[] = $notif4;
        
        $notif5 = new \stdClass();
        $notif5->id = 5;
        $notif5->title = 'Document rejeté';
        $notif5->message = 'Le document "Facture" a été rejeté. Motif : Document illisible.';
        $notif5->type = 'rejet';
        $notif5->read_at = null;
        $notif5->created_at = now()->subHours(6);
        $notif5->data = [
            'type' => 'rejet',
            'title' => 'Document rejeté',
            'message' => 'Le document "Facture" a été rejeté. Motif : Document illisible.'
        ];
        $notifications[] = $notif5;
        
        $notif6 = new \stdClass();
        $notif6->id = 6;
        $notif6->title = 'Rappel échéance';
        $notif6->message = 'Le délai pour le dossier "Contentieux ABC" expire dans 5 jours.';
        $notif6->type = 'default';
        $notif6->read_at = null;
        $notif6->created_at = now()->subHours(10);
        $notif6->data = [
            'type' => 'default',
            'title' => 'Rappel échéance',
            'message' => 'Le délai pour le dossier "Contentieux ABC" expire dans 5 jours.'
        ];
        $notifications[] = $notif6;
        
        $notif7 = new \stdClass();
        $notif7->id = 7;
        $notif7->title = 'Bienvenue sur ANP Legal System';
        $notif7->message = 'Bienvenue ' . $userName . ' ! Découvrez toutes les fonctionnalités de la plateforme.';
        $notif7->type = 'default';
        $notif7->read_at = now()->subDays(10);
        $notif7->created_at = now()->subDays(10);
        $notif7->data = [
            'type' => 'default',
            'title' => 'Bienvenue sur ANP Legal System',
            'message' => 'Bienvenue ' . $userName . ' ! Découvrez toutes les fonctionnalités de la plateforme.'
        ];
        $notifications[] = $notif7;
        
        $notif8 = new \stdClass();
        $notif8->id = 8;
        $notif8->title = 'Mise à jour système';
        $notif8->message = 'Une nouvelle version de la plateforme est disponible. Profitez des nouvelles fonctionnalités.';
        $notif8->type = 'default';
        $notif8->read_at = null;
        $notif8->created_at = now()->subHours(20);
        $notif8->data = [
            'type' => 'default',
            'title' => 'Mise à jour système',
            'message' => 'Une nouvelle version de la plateforme est disponible. Profitez des nouvelles fonctionnalités.'
        ];
        $notifications[] = $notif8;
        
        return collect($notifications);
    }
}