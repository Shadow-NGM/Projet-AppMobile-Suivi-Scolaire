package com.example.mobileapp_parent.data.model.Absences

import com.google.gson.annotations.SerializedName

data class Absence(
    val id: Int,
    @SerializedName("date_absence") val dateAbsence: String,
    val motif: String?,
    val justifie: Boolean,
    @SerializedName("periode") val periode: String? = "journee",  // ✅ Rend nullable
    @SerializedName("annee_scolaire") val anneeScolaire: String? = "2025-2026"  // ✅ Rend nullable
)

// ✅ Fonction utilitaire sécurisée
fun Absence.getPeriodeLabel(): String {
    return when (periode?.lowercase()) {
        "matin" -> "☀️ Matin"
        "apres_midi" -> "🌙 Après-midi"
        "journee" -> "Journée entière"
        null, "" -> "N/A"  // ✅ Gère le cas null
        else -> "N/A"
    }
}