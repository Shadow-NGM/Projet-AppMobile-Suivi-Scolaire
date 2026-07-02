<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Notification;
use Illuminate\Http\Request;

class ParentAnnonceController extends Controller
{
    /**
     * On liste toutes les annonces de l'école avec le statut de lecture personnalisé pour ce parent.
     */
    public function index(Request $request)
    {
        $parent = $request->user();

        $annonces = Annonce::orderBy('date_publication', 'desc')->get()->map(function ($annonce) use ($parent) {
            $notification = Notification::where('user_id', $parent->id)
                ->where('annonce_id', $annonce->id)
                ->first();

            return [
                'id' => $annonce->id,
                'titre' => $annonce->titre,
                'message' => $annonce->message,
                'date_publication' => $annonce->date_publication,
                'lu' => $notification ? (bool) $notification->lu : false
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $annonces
        ]);
    }

    /**
     * Cette fonction permet de marquer une annonce spécifique comme "Lue" depuis le telephone.
     */
    public function marquerCommeLue($id, Request $request)
    {
        $parent = $request->user();

        $annonce = Annonce::findOrFail($id);

        Notification::updateOrCreate(
            ['user_id' => $parent->id, 'annonce_id' => $annonce->id],
            ['lu' => true]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'L\'annonce a été marquée comme lue.'
        ]);
    }

    /**
     * On récupère les notifications (annonces non lues + compteur)
     * pour le badge sur la cloche.
     */
    public function notifications(Request $request)
    {
        $parent = $request->user();

        // Récupéreration de toutes les notifications du parent avec les annonces associées
        $notifications = Notification::with('annonce')
            ->where('user_id', $parent->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'annonce_id' => $notification->annonce_id,
                    'lu' => (bool) $notification->lu,
                    'annonce' => [
                        'id' => $notification->annonce->id,
                        'titre' => $notification->annonce->titre,
                        'message' => $notification->annonce->message,
                        'date_publication' => $notification->annonce->date_publication,
                    ],
                    'created_at' => $notification->created_at,
                ];
            });

        // Compteur de notifications non lues (pour le badge)
        $nonLues = Notification::where('user_id', $parent->id)
            ->where('lu', false)
            ->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'notifications' => $notifications,
                'non_lues' => $nonLues,
                'total' => $notifications->count(),
            ]
        ]);
    }

    
    public function marquerToutCommeLu(Request $request)
    {
        $parent = $request->user();

        Notification::where('user_id', $parent->id)
            ->where('lu', false)
            ->update(['lu' => true]);

        return response()->json([
            'status' => 'success',
            'message' => 'Toutes les notifications ont été marquées comme lues.'
        ]);
    }
}