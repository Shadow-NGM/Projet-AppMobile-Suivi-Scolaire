package com.example.mobileapp_parent.viewModel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Notes.NotesResponse
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

class NotesViewModel(private val repository: ParentRepository) : ViewModel() {

    // null = pas encore chargé
    private val _notesState = MutableStateFlow<Resource<NotesResponse>?>(null)
    val notesState: StateFlow<Resource<NotesResponse>?> = _notesState.asStateFlow()

    fun fetchNotes(eleveId: Int) {
        _notesState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.getNotes(eleveId)
                if (response.isSuccessful && response.body() != null) {
                    _notesState.value = Resource.Success(response.body()!!)
                } else {
                    val message = when (response.code()) {
                        401  -> "Session expirée. Veuillez vous reconnecter."
                        403  -> "Accès refusé à ces notes."
                        else -> "Erreur serveur (${response.code()})."
                    }
                    _notesState.value = Resource.Error(message)
                }
            } catch (e: Exception) {
                _notesState.value = Resource.Error("Connexion au serveur impossible.")
            }
        }
    }
}