<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Dossier;
use App\Models\Document;
use App\Models\Honoraire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SystemController extends Controller
{
    public function settings()
    {
        $user = Auth::user();
        
        // Statistiques pour tous les rôles
        $stats = [
            'total_users' => User::count(),
            'total_dossiers' => Dossier::count(),
            'total_documents' => Document::count(),
            'total_honoraires' => Honoraire::sum('montant_total') ?? 0,
        ];
        
        // Préférences utilisateur (stockées dans settings JSON)
        $settings = $user->settings ?? [
            'notifications_email' => true,
            'notifications_system' => true,
            'language' => 'fr',
            'items_per_page' => 10,
        ];
        
        // ✅ Correction : view('system.settings') au lieu de view('settings')
        return view('system.settings', compact('user', 'stats', 'settings'));
    }
    
    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        
        $settings = [
            'notifications_email' => $request->has('notifications_email'),
            'notifications_system' => $request->has('notifications_system'),
            'language' => $request->input('language', 'fr'),
            'items_per_page' => $request->input('items_per_page', 10),
        ];
        
        $user->update(['settings' => $settings]);
        
        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }
    
    public function sendSupportMessage(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'priority' => 'required|in:low,normal,high',
        ]);
        
        // Ici tu peux envoyer un email ou enregistrer en base
        \Log::info('Message de support', [
            'user' => Auth::user()->email,
            'user_name' => Auth::user()->name,
            'subject' => $request->subject,
            'priority' => $request->priority,
            'message' => $request->message,
        ]);
        
        return redirect()->back()->with('success', 'Votre message a été envoyé. Nous vous répondrons dans les plus brefs délais.');
    }
}