package com.example.mobileapp_parent.data.repository

import com.example.mobileapp_parent.data.remote.ApiService
import com.example.mobileapp_parent.data.model.Auth.*
import com.example.mobileapp_parent.data.model.Absences.*
import com.example.mobileapp_parent.data.model.Annonces.*
import com.example.mobileapp_parent.data.model.Notes.*
import com.example.mobileapp_parent.data.model.Paiements.*
import com.example.mobileapp_parent.data.model.Parent.*
import okhttp3.ResponseBody
import retrofit2.Response

// ✅ Le repository prend un ApiService en paramètre, PAS un Context
class ParentRepository(private val apiService: ApiService) {

    suspend fun login(request: LoginRequest): Response<LoginResponse> {
        return apiService.login(request)
    }

    suspend fun logout(): Response<MessageResponse> {
        return apiService.logout()
    }

    suspend fun changePassword(request: ChangePasswordRequest): Response<MessageResponse> {
        return apiService.changePassword(request)
    }

    suspend fun getEnfants(): Response<EnfantsResponse> {
        return apiService.getEnfants()
    }

    suspend fun getResumeEnfant(eleveId: Int, trimestre: Int = 1): Response<ResumeEnfantResponse> =
        apiService.getResumeEnfant(eleveId, trimestre)


    suspend fun getNotes(eleveId: Int): Response<NotesResponse> {
        return apiService.getNotes(eleveId)
    }

    suspend fun getPaiements(eleveId: Int): Response<PaiementsResponse> {
        return apiService.getPaiements(eleveId)
    }

    suspend fun downloadRecu(paiementId: Int): Response<ResponseBody> {
        return apiService.downloadRecu(paiementId)
    }

    suspend fun getAbsences(eleveId: Int): Response<AbsencesResponse> {
        return apiService.getAbsences(eleveId)
    }

    suspend fun getAnnonces(): Response<AnnoncesResponse> {
        return apiService.getAnnonces()
    }

    suspend fun marquerAnnonceLue(annonceId: Int): Response<MessageResponse> {
        return apiService.marquerAnnonceLue(annonceId)
    }

    // ---- Profil ----
    suspend fun getParentProfil(): Response<ParentInfoResponse> = apiService.getParentProfil()

    // Notifications
    suspend fun getNotifications(): Response<NotificationResponse> =
        apiService.getNotifications()

    suspend fun marquerToutLu(): Response<MessageResponse> =
        apiService.marquerToutLu()
}