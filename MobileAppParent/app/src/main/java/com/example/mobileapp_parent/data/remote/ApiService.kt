package com.example.mobileapp_parent.data.remote

import com.example.mobileapp_parent.data.model.Absences.AbsencesResponse
import com.example.mobileapp_parent.data.model.Annonces.AnnoncesResponse
import com.example.mobileapp_parent.data.model.Annonces.NotificationResponse
import com.example.mobileapp_parent.data.model.Auth.ChangePasswordRequest
import com.example.mobileapp_parent.data.model.Auth.LoginRequest
import com.example.mobileapp_parent.data.model.Auth.LoginResponse
import com.example.mobileapp_parent.data.model.Auth.MessageResponse
import com.example.mobileapp_parent.data.model.Notes.NotesResponse
import com.example.mobileapp_parent.data.model.Paiements.PaiementsResponse
import com.example.mobileapp_parent.data.model.Parent.EnfantsResponse
import com.example.mobileapp_parent.data.model.Parent.ParentInfoResponse
import com.example.mobileapp_parent.data.model.Parent.ResumeEnfantResponse
import okhttp3.ResponseBody
import retrofit2.Response
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.POST
import retrofit2.http.Path
import retrofit2.http.Query

interface ApiService {

    // --- ROUTES PUBLIQUES ---
    @POST("login")
    suspend fun login(
        @Body request: LoginRequest
    ): Response<LoginResponse>

    // --- ROUTES SOUS SANCTUM ---
    @POST("logout")
    suspend fun logout(): Response<MessageResponse>

    @POST("parent/change-password")
    suspend fun changePassword(
        @Body request: ChangePasswordRequest
    ): Response<MessageResponse>

    // --- ROUTES SÉCURISÉES (MIDDLEWARE password.changed) ---

    @GET("parent/enfants")
    suspend fun getEnfants(): Response<EnfantsResponse>

    @GET("eleve/{id}/resume")
    suspend fun getResumeEnfant(
        @Path("id") eleveId: Int,
        @Query("trimestre") trimestre: Int = 1
    ): Response<ResumeEnfantResponse>

    @GET("enfants/{id}/notes")
    suspend fun getNotes(
        @Path("id") eleveId: Int
    ): Response<NotesResponse>

    @GET("enfants/{id}/paiements")
    suspend fun getPaiements(
        @Path("id") eleveId: Int
    ): Response<PaiementsResponse>

    @GET("paiements/{id}/recu")
    suspend fun downloadRecu(
        @Path("id") paiementId: Int
    ): Response<ResponseBody>

    @GET("enfants/{id}/absences")
    suspend fun getAbsences(
        @Path("id") eleveId: Int
    ): Response<AbsencesResponse>

    @GET("annonces")
    suspend fun getAnnonces(): Response<AnnoncesResponse>

    @POST("annonces/{id}/lue")
    suspend fun marquerAnnonceLue(
        @Path("id") annonceId: Int
    ): Response<MessageResponse>

    // Notifications
    @GET("notifications")
    suspend fun getNotifications(): Response<NotificationResponse>

    @POST("notifications/marquer-tout-lu")
    suspend fun marquerToutLu(): Response<MessageResponse>

    @GET("parent/profil")
    suspend fun getParentProfil(): Response<ParentInfoResponse>
}