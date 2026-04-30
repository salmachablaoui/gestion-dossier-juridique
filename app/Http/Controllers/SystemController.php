<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Document;
use App\Models\Dossier;
use App\Models\Honoraire;

class SystemController extends Controller
{
    public function settings()
    {
        $user = Auth::user();
        $settings = json_decode($user->settings ?? '{}', true);
        
        $defaultSettings = [
            'notifications_email' => true,
            'notifications_system' => true,
            'language' => 'fr',
            'theme' => 'light',
            'items_per_page' => 10,
        ];
        
        $settings = array_merge($defaultSettings, $settings);
        
        return view('system.settings', compact('user', 'settings'));
    }
    
    public function updateSettings(Request $request)
    {
        $request->validate([
            'notifications_email' => 'boolean',
            'notifications_system' => 'boolean',
            'language' => 'in:fr,en,ar',
            'theme' => 'in:light,dark',
            'items_per_page' => 'in:10,25,50,100',
        ]);
        
        $user = Auth::user();
        $settings = json_decode($user->settings ?? '{}', true);
        
        $settings['notifications_email'] = $request->boolean('notifications_email');
        $settings['notifications_system'] = $request->boolean('notifications_system');
        $settings['language'] = $request->input('language', 'fr');
        $settings['theme'] = $request->input('theme', 'light');
        $settings['items_per_page'] = $request->input('items_per_page', 10);
        
        $user->settings = json_encode($settings);
        $user->save();
        
        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès');
    }
    
    public function help()
    {
        $user = Auth::user();
        $role = $user->role;
        
        // FAQ communes à tous les rôles
        $commonFaqs = [
            [
                'question' => 'Comment modifier mon mot de passe ?',
                'answer' => 'Allez dans "Paramètres" puis cliquez sur "Changer le mot de passe" dans la section Sécurité.'
            ],
            [
                'question' => 'Comment personnaliser mes notifications ?',
                'answer' => 'Rendez-vous dans "Paramètres" et choisissez vos préférences de notification.'
            ],
            [
                'question' => 'Comment changer la langue de l\'application ?',
                'answer' => 'Dans "Paramètres", sélectionnez votre langue préférée dans le menu déroulant.'
            ],
        ];
        
        // FAQ spécifiques selon le rôle
        $roleFaqs = [];
        
        if ($role === 'admin') {
            $roleFaqs = [
                [
                    'question' => 'Comment ajouter un nouvel utilisateur ?',
                    'answer' => 'Allez dans "Administration" > "Gestion des utilisateurs" et cliquez sur "Ajouter".'
                ],
                [
                    'question' => 'Comment gérer les avocats ?',
                    'answer' => 'Dans "Gestion des avocats", vous pouvez ajouter, modifier ou supprimer des avocats.'
                ],
                [
                    'question' => 'Comment consulter les statistiques globales ?',
                    'answer' => 'Le tableau de bord affiche les statistiques générales de la plateforme.'
                ],
            ];
        } elseif ($role === 'juriste') {
            $roleFaqs = [
                [
                    'question' => 'Comment créer un dossier juridique ?',
                    'answer' => 'Allez dans "Dossiers juridiques" et cliquez sur "Nouveau dossier".'
                ],
                [
                    'question' => 'Comment valider un document ?',
                    'answer' => 'Allez dans "Documents à valider", consultez le document et cliquez sur "Valider" ou "Rejeter".'
                ],
                [
                    'question' => 'Comment suivre l\'avancement de mes dossiers ?',
                    'answer' => 'Utilisez le menu "Suivi dossiers" pour voir l\'évolution de vos dossiers.'
                ],
            ];
        } elseif ($role === 'responsable_scan') {
            $roleFaqs = [
                [
                    'question' => 'Comment ajouter des documents à scanner ?',
                    'answer' => 'Allez dans "Dossiers à scanner", sélectionnez un dossier et ajoutez le document via le formulaire.'
                ],
                [
                    'question' => 'Comment scanner un document ?',
                    'answer' => 'Après avoir ajouté un document, cliquez sur "Scanner" et uploadez le fichier.'
                ],
                [
                    'question' => 'Où trouver l\'historique des scans ?',
                    'answer' => 'Dans "Historique scans", vous trouverez tous les documents traités.'
                ],
            ];
        }
        
        $faqs = array_merge($commonFaqs, $roleFaqs);
        
        // Statistiques pour le dashboard d'aide
        $stats = [
            'total_users' => User::count(),
            'total_dossiers' => Dossier::count(),
            'total_documents' => Document::count(),
            'total_honoraires' => Honoraire::sum('montant_total'),
        ];
        
        return view('system.help', compact('user', 'faqs', 'stats', 'role'));
    }
    
    public function sendSupportMessage(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'priority' => 'required|in:low,normal,high',
        ]);
        
        $user = Auth::user();
        
        // Sauvegarder en session pour affichage temporaire
        $messages = session()->get('support_messages', []);
        array_unshift($messages, [
            'id' => uniqid(),
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'user' => $user->name,
            'email' => $user->email,
            'status' => 'envoyé',
            'created_at' => now()->format('d/m/Y H:i'),
        ]);
        
        // Garder seulement les 10 derniers messages
        $messages = array_slice($messages, 0, 10);
        session()->put('support_messages', $messages);
        
        return redirect()->back()->with('success', 'Votre message a été envoyé au support. Nous vous répondrons dans les plus brefs délais.');
    }
}