package com.example.mobileapp_parent.data.model.Parent

import com.example.mobileapp_parent.data.model.Parent.Eleve

data class EnfantsResponse(
    val status: String,
    val data: List<Eleve>
)