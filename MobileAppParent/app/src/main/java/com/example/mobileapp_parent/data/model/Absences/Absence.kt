package com.example.mobileapp_parent.data.model.Absences

import com.google.gson.annotations.SerializedName

data class Absence(
    val id: Int,
    @SerializedName("date_absence") val dateAbsence: String,
    val motif: String?,
    val justifie: Boolean,
    @SerializedName("periode") val periode: String? = "journee",
    @SerializedName("annee_scolaire") val anneeScolaire: String? = "2025-2026"
)

// Fonction utilitaire sécurisée
fun Absence.getPeriodeLabel(): String {
    return when (periode?.lowercase()) {
        "matin" -> "☀️ Matin"
        "apres_midi" -> "🌙 Après-midi"
        "journee" -> "Journée entière"
        null, "" -> "N/A"  // On gère le cas null
        else -> "N/A"
    }
}