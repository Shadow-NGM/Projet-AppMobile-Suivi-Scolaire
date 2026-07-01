package com.example.mobileapp_parent.data.model.Auth

data class LoginRequest(
    val email: String,
    val password: String // Correspond au champ 'password' attendu par Laravel
)