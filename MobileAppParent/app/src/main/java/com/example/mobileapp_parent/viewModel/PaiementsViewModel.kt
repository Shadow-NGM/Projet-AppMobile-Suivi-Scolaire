package com.example.mobileapp_parent.viewModel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Paiements.PaiementsResponse
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import okhttp3.ResponseBody

class PaiementsViewModel(private val repository: ParentRepository) : ViewModel() {

    // ✅ null = pas encore chargé
    private val _paiementsState = MutableStateFlow<Resource<PaiementsResponse>?>(null)
    val paiementsState: StateFlow<Resource<PaiementsResponse>?> = _paiementsState.asStateFlow()

    private val _downloadState = MutableStateFlow<Resource<ResponseBody>?>(null)
    val downloadState: StateFlow<Resource<ResponseBody>?> = _downloadState.asStateFlow()

    fun fetchPaiements(eleveId: Int) {
        _paiementsState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.getPaiements(eleveId)
                if (response.isSuccessful && response.body() != null) {
                    _paiementsState.value = Resource.Success(response.body()!!)
                } else {
                    val message = when (response.code()) {
                        401  -> "Session expirée. Veuillez vous reconnecter."
                        403  -> "Accès refusé."
                        else -> "Erreur serveur (${response.code()})."
                    }
                    _paiementsState.value = Resource.Error(message)
                }
            } catch (e: Exception) {
                _paiementsState.value = Resource.Error("Problème de connexion réseau.")
            }
        }
    }

    fun downloadRecu(paiementId: Int) {
        _downloadState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.downloadRecu(paiementId)
                if (response.isSuccessful && response.body() != null) {
                    _downloadState.value = Resource.Success(response.body()!!)
                } else {
                    _downloadState.value = Resource.Error("Le reçu est introuvable sur le serveur.")
                }
            } catch (e: Exception) {
                _downloadState.value = Resource.Error("Échec du téléchargement du reçu.")
            }
        }
    }

    fun resetDownloadState() {
        _downloadState.value = null
    }
}