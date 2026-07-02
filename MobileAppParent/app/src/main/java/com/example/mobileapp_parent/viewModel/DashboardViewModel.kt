package com.example.mobileapp_parent.viewModel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Parent.*
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

class DashboardViewModel(
    private val repository: ParentRepository
) : ViewModel() {

    // ================================
    // ÉTATS
    // ================================
    private val _enfantsState = MutableStateFlow<Resource<EnfantsResponse>?>(null)
    val enfantsState: StateFlow<Resource<EnfantsResponse>?> = _enfantsState.asStateFlow()

    private val _resumeState = MutableStateFlow<Resource<ResumeEnfantResponse>?>(null)
    val resumeState: StateFlow<Resource<ResumeEnfantResponse>?> = _resumeState.asStateFlow()

    // ================================
    // FONCTIONS
    // ================================

    /**
     * On Charge la liste des enfants du parent
     */
    fun fetchEnfants() {
        _enfantsState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.getEnfants()
                if (response.isSuccessful && response.body() != null) {
                    _enfantsState.value = Resource.Success(response.body()!!)
                } else {
                    _enfantsState.value = Resource.Error("Erreur lors du chargement des enfants")
                }
            } catch (e: Exception) {
                _enfantsState.value = Resource.Error("Erreur réseau")
            }
        }
    }

    /**
     * On charge le résumé d'un enfant pour un trimestre donné
     * @param eleveId ID de l'élève
     * @param trimestre Numéro du trimestre (1, 2, 3)
     */
    fun fetchResumeEnfant(eleveId: Int, trimestre: Int = 1) {
        _resumeState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.getResumeEnfant(eleveId, trimestre)
                if (response.isSuccessful && response.body() != null) {
                    _resumeState.value = Resource.Success(response.body()!!)
                } else {
                    _resumeState.value = Resource.Error("Impossible de charger le résumé")
                }
            } catch (e: Exception) {
                _resumeState.value = Resource.Error("Erreur de connexion")
            }
        }
    }
}