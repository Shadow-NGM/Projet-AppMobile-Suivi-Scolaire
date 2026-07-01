package com.example.mobileapp_parent.viewModel

import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Annonces.Notification
import com.example.mobileapp_parent.data.model.Annonces.NotificationData
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

class NotificationViewModel(
    private val repository: ParentRepository
) : ViewModel() {

    private val _notificationState = MutableStateFlow<Resource<NotificationData>?>(null)
    val notificationState: StateFlow<Resource<NotificationData>?> = _notificationState.asStateFlow()

    private val _nonLues = MutableStateFlow<Int>(0)
    val nonLues: StateFlow<Int> = _nonLues.asStateFlow()

    fun fetchNotifications() {
        _notificationState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.getNotifications()
                if (response.isSuccessful && response.body() != null) {
                    val data = response.body()!!.data
                    _nonLues.value = data.nonLues
                    _notificationState.value = Resource.Success(data)
                } else {
                    _notificationState.value = Resource.Error("Impossible de charger les notifications")
                }
            } catch (e: Exception) {
                _notificationState.value = Resource.Error("Erreur réseau : ${e.message}")
            }
        }
    }

    fun marquerToutLu() {
        viewModelScope.launch {
            try {
                val response = repository.marquerToutLu()
                if (response.isSuccessful) {
                    // Recharger après avoir tout marqué
                    fetchNotifications()
                }
            } catch (e: Exception) {
                // Gérer l'erreur
            }
        }
    }

    fun resetState() {
        _notificationState.value = null
    }
}