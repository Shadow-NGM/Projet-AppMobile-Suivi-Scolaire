package com.example.mobileapp_parent.viewModel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Annonces.*
import com.example.mobileapp_parent.data.model.Auth.MessageResponse
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

class AnnoncesViewModel(private val repository: ParentRepository) : ViewModel() {

    // ✅ Initialiser à null (pas chargé)
    private val _annoncesState = MutableStateFlow<Resource<AnnoncesResponse>?>(null)
    val annoncesState: StateFlow<Resource<AnnoncesResponse>?> = _annoncesState.asStateFlow()

    private val _actionState = MutableStateFlow<Resource<MessageResponse>?>(null)
    val actionState: StateFlow<Resource<MessageResponse>?> = _actionState.asStateFlow()

    // ❌ SUPPRIME LE BLOC init
    // init {
    //     fetchAnnonces()
    // }

    // ✅ Fonction explicite pour charger les annonces
    fun fetchAnnonces() {
        _annoncesState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.getAnnonces()
                if (response.isSuccessful && response.body() != null) {
                    _annoncesState.value = Resource.Success(response.body()!!)
                } else {
                    _annoncesState.value = Resource.Error("Impossible de mettre à jour le flux des annonces.")
                }
            } catch (e: Exception) {
                _annoncesState.value = Resource.Error("Pas de connexion internet.")
            }
        }
    }

    fun marquerCommeLue(annonceId: Int) {
        viewModelScope.launch {
            try {
                val response = repository.marquerAnnonceLue(annonceId)
                if (response.isSuccessful && response.body() != null) {
                    _actionState.value = Resource.Success(response.body()!!)
                    // On rafraîchit la liste localement pour actualiser l'état visuel à l'écran
                    fetchAnnonces()
                }
            } catch (e: Exception) {
                _actionState.value = Resource.Error("Erreur lors de la mise à jour de l'annonce.")
            }
        }
    }

    fun resetActionState() {
        _actionState.value = null
    }
}