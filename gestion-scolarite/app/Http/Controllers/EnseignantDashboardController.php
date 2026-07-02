<?php
namespace App\Http\Controllers;

use App\Models\Affectation;
use Illuminate\Support\Facades\Auth;

class EnseignantDashboardController extends Controller
{
    public function index()
    {
        $affectations = Affectation::with('classe')
            ->where('enseignant_id', Auth::id())
            ->where('annee_scolaire', '2025-2026')
            ->get();

        return view('enseignant.dashboard', compact('affectations'));
    }
}