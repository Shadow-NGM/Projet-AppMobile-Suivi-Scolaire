package com.example.mobileapp_parent.data.model.Parent

import com.google.gson.annotations.SerializedName

data class Eleve(
    val id: Int,
    val nom: String,
    val prenom: String,
    @SerializedName("statut_scolaire") val statutScolaire: String?,
    @SerializedName("ecole_classe_id") val ecoleClasseId: Int?,
    val classe: Classe?,
    @SerializedName("photo_url")
    val photoUrl: String? = null
)

// Petit conteneur pour le résumé de la route /eleve/{id}/resume
data class EleveResume(
    val id: Int,
    val nom: String,
    val prenom: String,
    val classe: String
)