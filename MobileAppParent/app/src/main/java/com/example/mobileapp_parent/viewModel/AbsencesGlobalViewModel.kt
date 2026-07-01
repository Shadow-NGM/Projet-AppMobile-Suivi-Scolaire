package com.example.mobileapp_parent.viewModel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Absences.Absence
import com.example.mobileapp_parent.data.model.Parent.Eleve
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

data class AbsenceGlobal(
    val eleve: Eleve,
    val dateAbsence: String,
    val motif: String?,
    val justifie: Boolean,
    val periode: String = "journee"
)

class AbsencesGlobalViewModel(
    private val repository: ParentRepository
) : ViewModel() {

    private val _absencesState = MutableStateFlow<Resource<List<AbsenceGlobal>>?>(null)
    val absencesState: StateFlow<Resource<List<AbsenceGlobal>>?> = _absencesState.asStateFlow()

    fun fetchAllAbsences() {
        _absencesState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val enfantsResponse = repository.getEnfants()
                if (!enfantsResponse.isSuccessful || enfantsResponse.body() == null) {
                    _absencesState.value = Resource.Error("Impossible de récupérer les enfants")
                    return@launch
                }

                val enfants = enfantsResponse.body()!!.data
                val allAbsences = mutableListOf<AbsenceGlobal>()

                enfants.forEach { eleve ->
                    val absencesResponse = repository.getAbsences(eleve.id)
                    if (absencesResponse.isSuccessful && absencesResponse.body() != null) {
                        // ✅ Récupérer la liste des absences depuis AbsencesResponse
                        val absences = absencesResponse.body()!!.data
                        absences.forEach { absence ->
                            allAbsences.add(
                                AbsenceGlobal(
                                    eleve = eleve,
                                    dateAbsence = absence.dateAbsence,
                                    motif = absence.motif,
                                    justifie = absence.justifie,
                                    periode = absence.periode ?: "journee"
                                )
                            )
                        }
                    }
                }

                val sorted = allAbsences.sortedByDescending { it.dateAbsence }
                _absencesState.value = Resource.Success(sorted)

            } catch (e: Exception) {
                _absencesState.value = Resource.Error("Erreur réseau : ${e.message}")
            }
        }
    }
}