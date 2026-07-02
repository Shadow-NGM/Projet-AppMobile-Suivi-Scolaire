<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ParentAuthController extends Controller
{
    /**Notre fonction de connexion */

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        //Si tout est ok, et bah on cherche le parent en question
        $user = User::where('email', $request->email)->where('role', 'parent')->first();

        // on passe aux verifications
        if(!$user || !Hash::check($request->password, $user->password))
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Identifiants de connexion incorrects.'
            ],401);
        }

        $token = $user->createToken('mobile_parent_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Connexion réussie.',
            'token' => $token,
            'password_changed' => (bool) $user->password_changed, // Utile pour l'affichage de l'écran de blocage sous Compose
            'parent' => [
                'id' => $user->id,
                'name' => $user->name,
                'prenom' => $user->prenom,
                'email' => $user->email,
                'telephone' => $user->telephone
            ]
        ], 200);
    }

    /*On permet le changement du mot de passe*/
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'=> 'nullable|string',
            'new_password' => 'required|min:8|confirmed'
        ]);

        $user = $request->user(); // ici on recupere le parent en question

        //On verifie si l'ancien password est correct
        if(!Hash::check($request->current_password, $user->password))
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Le mot de passe actuel est incorrect.'
            ],422);
        }

        // On fait une mise à jour du password
        $user->update([
            'password' => Hash::make($request->new_password),
            'password_changed' => true
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Votre mot de passe a été modifié avec succès. Vous pouvez maintenant accéder à votre tableau de bord.'
        ], 200);
    }

    /**Deconnexion */
    public function logout(Request $request)
    {
        // On supprime le token actuel utilisé par le smartphone
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Déconnexion réussie.'
        ], 200);
    }

}