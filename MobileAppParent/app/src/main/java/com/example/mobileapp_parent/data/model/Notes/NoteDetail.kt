package com.example.mobileapp_parent.data.model.Notes

import com.google.gson.annotations.SerializedName

data class NoteDetail(
    val id: Int,
    val matiere: String,
    val note: Double,
    @SerializedName("bareme_max") val baremeMax: Double,
    val coefficient: Int
)

data class TrimestreGroup(
    @SerializedName("moyenne_trimestre") val moyenneTrimestre: Double,
    val details: List<NoteDetail>
)