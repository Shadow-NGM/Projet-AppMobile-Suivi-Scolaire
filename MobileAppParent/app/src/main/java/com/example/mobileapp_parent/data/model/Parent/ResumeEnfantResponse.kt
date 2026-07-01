package com.example.mobileapp_parent.data.model.Parent

import com.google.gson.annotations.SerializedName

data class ResumeEnfantResponse(
    val status: String,
    val data: ResumeData
)

data class ResumeData(
    val eleve: EleveResume,
    val statistiques: StatistiquesResume,
    @SerializedName("dernieres_notes") val dernieresNotes: List<DerniereNoteResume>,
    @SerializedName("photo_url")  //
    val photoUrl: String? = null
)

data class StatistiquesResume(
    @SerializedName("moyenne_generale") val moyenneGenerale: Double,
    val rang: String,
    @SerializedName("total_absences") val totalAbsences: Int ,
    @SerializedName("moyenne_annuelle") val moyenneAnnuelle: Double?,
)

data class DerniereNoteResume(
    val matiere: String,
    val note: Double,
    @SerializedName("bareme_max") val baremeMax: Double,
    val trimestre: Int
)