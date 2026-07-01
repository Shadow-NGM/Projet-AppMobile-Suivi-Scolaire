package com.example.mobileapp_parent.data.model.Parent

import com.google.gson.annotations.SerializedName

data class Classe(
    val id: Int,
    val nom: String,
    @SerializedName("frais_scolarite") val fraisScolarite: Double?
)