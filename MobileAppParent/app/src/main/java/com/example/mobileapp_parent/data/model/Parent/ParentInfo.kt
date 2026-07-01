package com.example.mobileapp_parent.data.model.Parent

data class ParentInfo(
    val id: Int,
    val nom: String,
    val prenom: String,
    val email: String,
    val telephone: String?
)

data class ParentInfoResponse(
    val status: String,
    val data: ParentInfo
)