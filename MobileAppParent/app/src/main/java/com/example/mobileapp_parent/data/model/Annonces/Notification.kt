package com.example.mobileapp_parent.data.model.Annonces

import com.google.gson.annotations.SerializedName

data class NotificationResponse(
    val status: String,
    val data: NotificationData
)

data class NotificationData(
    @SerializedName("notifications")
    val notifications: List<Notification>,
    @SerializedName("non_lues")
    val nonLues: Int,
    val total: Int
)

data class Notification(
    val id: Int,
    @SerializedName("annonce_id")
    val annonceId: Int,
    val lu: Boolean,
    val annonce: Annonce,
    @SerializedName("created_at")
    val createdAt: String
)