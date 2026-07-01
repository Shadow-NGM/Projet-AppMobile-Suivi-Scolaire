package com.example.mobileapp_parent.viewModel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

data class FinanceGlobal(
    val eleveId: Int,
    val eleveNom: String,
    val fraisScolariteTotal: Double,
    val totalPaye: Double,
    val photoUrl: String? = null
)

class FinanceGlobalViewModel(
    private val repository: ParentRepository
) : ViewModel() {

    private val _financeState = MutableStateFlow<Resource<List<FinanceGlobal>>?>(null)
    val financeState: StateFlow<Resource<List<FinanceGlobal>>?> = _financeState.asStateFlow()

    fun fetchAllFinances() {
        _financeState.value = Resource.Loading
        viewModelScope.launch {
            try {
                // 1. Récupérer les enfants du parent
                val enfantsResponse = repository.getEnfants()
                if (!enfantsResponse.isSuccessful || enfantsResponse.body() == null) {
                    _financeState.value = Resource.Error("Impossible de récupérer les enfants")
                    return@launch
                }

                val enfants = enfantsResponse.body()!!.data

                // 2. Pour chaque enfant, récupérer ses paiements
                val allFinances = mutableListOf<FinanceGlobal>()
                for (eleve in enfants) {
                    val paiementsResponse = repository.getPaiements(eleve.id)
                    if (paiementsResponse.isSuccessful && paiementsResponse.body() != null) {
                        val paiements = paiementsResponse.body()!!
                        allFinances.add(
                            FinanceGlobal(
                                eleveId = eleve.id,
                                eleveNom = "${eleve.prenom} ${eleve.nom}",
                                photoUrl = eleve.photoUrl,
                                fraisScolariteTotal = paiements.data.fraisScolariteTotal,
                                totalPaye = paiements.data.totalPaye
                            )
                        )
                    }
                }

                _financeState.value = Resource.Success(allFinances)

            } catch (e: Exception) {
                _financeState.value = Resource.Error("Erreur réseau : ${e.message}")
            }
        }
    }
}