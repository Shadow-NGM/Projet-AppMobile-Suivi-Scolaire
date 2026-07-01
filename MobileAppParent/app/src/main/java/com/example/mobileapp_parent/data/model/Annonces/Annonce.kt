package com.example.mobileapp_parent.data.model.Annonces

import com.google.gson.annotations.SerializedName

data class Annonce(
    val id: Int,
    val titre: String,
    val message: String,
    @SerializedName("date_publication") val datePublication: String,
    val lu: Boolean
)