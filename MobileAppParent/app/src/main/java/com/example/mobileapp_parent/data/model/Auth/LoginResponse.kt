package com.example.mobileapp_parent.data.model.Auth

import com.example.mobileapp_parent.data.model.Parent.ParentInfo
import com.google.gson.annotations.SerializedName

data class LoginResponse(
    val status: String,
    val message: String,
    val token: String?,
    @SerializedName("password_changed") val passwordChanged: Boolean,
    val parent: ParentInfo?
)