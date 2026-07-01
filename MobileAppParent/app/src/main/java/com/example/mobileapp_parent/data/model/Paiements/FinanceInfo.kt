package com.example.mobileapp_parent.data.model.Paiements

import com.google.gson.annotations.SerializedName

data class FinanceInfo(
    @SerializedName("frais_scolarite_total") val fraisScolariteTotal: Double,
    @SerializedName("total_paye") val totalPaye: Double,
    @SerializedName("reste_a_payer") val resteAPayer: Double,
    @SerializedName("historique_versements") val historiqueVersements: List<Paiement>
)