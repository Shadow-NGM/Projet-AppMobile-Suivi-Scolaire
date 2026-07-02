<?php

namespace App\Services;

use App\Models\Eleve;

class MoyenneService
{
    /**
     * Calcule la moyenne pondérée sur une collection de notes.
     * Toutes les notes sont normalisées sur 10 avant pondération.
     */
    public function calculerMoyennePonderee($notes): float
    {
        $totalPoints       = 0;
        $totalCoefficients = 0;

        foreach ($notes as $note) {
            $config = $note->classeMatiere;
            if (!$config || $config->bareme_max == 0) continue;

            // Normalisation sur 10 : ex. 16/20 → 8/10
            $noteSur10          = ($note->note / $config->bareme_max) * 10;
            $totalPoints       += $noteSur10 * $config->coefficient;
            $totalCoefficients += $config->coefficient;
        }

        return $totalCoefficients > 0
            ? round($totalPoints / $totalCoefficients, 2)
            : 0.0;
    }

    /**
     * Moyenne générale annuelle d'un élève.
     */
    public function moyenneGeneraleAnuelle(Eleve $eleve, string $anneeScolaire): float
    {
        $notes = $eleve->notes()
            ->where('annee_scolaire', $anneeScolaire)
            ->with('classeMatiere')
            ->get();

        return $this->calculerMoyennePonderee($notes);
    }

    /**
     * ✅ NOUVEAU : Moyenne d'un élève pour un trimestre spécifique
     */
    public function moyenneParTrimestre(Eleve $eleve, string $anneeScolaire, int $trimestre): float
    {
        $notes = $eleve->notes()
            ->where('annee_scolaire', $anneeScolaire)
            ->where('trimestre', $trimestre)
            ->with('classeMatiere')
            ->get();

        return $this->calculerMoyennePonderee($notes);
    }

    /**
     * Rang de l'élève dans sa classe parmi les élèves actifs.
     * Utilise les notes déjà chargées pour éviter le N+1.
     */
    public function calculerRang(Eleve $eleve, string $anneeScolaire): string
    {
        // Uniquement les élèves actifs de la même classe
        $camarades = Eleve::where('ecole_classe_id', $eleve->ecole_classe_id)
            ->where('statut_scolaire', 'actif')
            ->with(['notes' => function ($q) use ($anneeScolaire) {
                $q->where('annee_scolaire', $anneeScolaire)
                  ->with('classeMatiere');
            }])
            ->get();

        // Calcul avec les notes déjà chargées — aucune requête supplémentaire
        $classement = $camarades->map(fn($c) => [
            'id'      => $c->id,
            'moyenne' => $this->calculerMoyennePonderee($c->notes),
        ])->sortByDesc('moyenne')->values();

        $index = $classement->search(fn($item) => $item['id'] === $eleve->id);

        if ($index === false) return 'N/A';

        $rang = $index + 1;
        return $rang . ($rang === 1 ? 'er' : 'ème');
    }

    /**
     * ✅ NOUVEAU : Rang de l'élève dans sa classe pour un trimestre spécifique
     */
    public function calculerRangParTrimestre(Eleve $eleve, string $anneeScolaire, int $trimestre): string
    {
        // Uniquement les élèves actifs de la même classe
        $camarades = Eleve::where('ecole_classe_id', $eleve->ecole_classe_id)
            ->where('statut_scolaire', 'actif')
            ->with(['notes' => function ($q) use ($anneeScolaire, $trimestre) {
                $q->where('annee_scolaire', $anneeScolaire)
                  ->where('trimestre', $trimestre)
                  ->with('classeMatiere');
            }])
            ->get();

        // Calcul avec les notes déjà chargées
        $classement = $camarades->map(fn($c) => [
            'id'      => $c->id,
            'moyenne' => $this->calculerMoyennePonderee($c->notes),
        ])->sortByDesc('moyenne')->values();

        $index = $classement->search(fn($item) => $item['id'] === $eleve->id);

        if ($index === false) return 'N/A';

        $rang = $index + 1;
        return $rang . ($rang === 1 ? 'er' : 'ème');
    }

    /**
     * ✅ Calcule la moyenne annuelle à partir des moyennes trimestrielles
     * Retourne null si aucun trimestre n'a de notes
     */
    public function moyenneAnnuelle(Eleve $eleve, string $anneeScolaire): ?float
    {
        $trimestres = [1, 2, 3];
        $moyennesTrimestres = [];
        
        foreach ($trimestres as $trimestre) {
            $moyenne = $this->moyenneParTrimestre($eleve, $anneeScolaire, $trimestre);
            if ($moyenne > 0) {
                $moyennesTrimestres[] = $moyenne;
            }
        }
        
        if (empty($moyennesTrimestres)) {
            return null;
        }
        
        return round(array_sum($moyennesTrimestres) / count($moyennesTrimestres), 2);
    }
}