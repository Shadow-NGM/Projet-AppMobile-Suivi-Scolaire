package com.example.mobileapp_parent.data.model.Paiements

import com.google.gson.annotations.SerializedName

data class Paiement(
    val id: Int,
    val montant: Double,
    val reference: String,
    @SerializedName("date_paiement") val datePaiement: String
)