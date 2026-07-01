package com.example.mobileapp_parent.viewModel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Absences.AbsencesResponse
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

class AbsencesViewModel(private val repository: ParentRepository) : ViewModel() {

    // ✅ null = pas encore chargé
    private val _absencesState = MutableStateFlow<Resource<AbsencesResponse>?>(null)
    val absencesState: StateFlow<Resource<AbsencesResponse>?> = _absencesState.asStateFlow()

    fun fetchAbsences(eleveId: Int) {
        _absencesState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.getAbsences(eleveId)
                if (response.isSuccessful && response.body() != null) {
                    _absencesState.value = Resource.Success(response.body()!!)
                } else {
                    val message = when (response.code()) {
                        401  -> "Session expirée. Veuillez vous reconnecter."
                        403  -> "Accès refusé."
                        else -> "Erreur serveur (${response.code()})."
                    }
                    _absencesState.value = Resource.Error(message)
                }
            } catch (e: Exception) {
                _absencesState.value = Resource.Error("Erreur réseau.")
            }
        }
    }
}