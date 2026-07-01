package com.example.mobileapp_parent.viewModel

import android.content.Context
import androidx.compose.runtime.mutableStateOf
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Auth.*
import com.example.mobileapp_parent.data.model.Parent.ParentInfo
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.utils.TokenManager
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import org.json.JSONObject

class ProfileViewModel(
    private val repository: ParentRepository
) : ViewModel() {

    // ================================
    // ÉTATS
    // ================================
    private val _passwordChangeState = MutableStateFlow<Resource<MessageResponse>?>(null)
    val passwordChangeState: StateFlow<Resource<MessageResponse>?> = _passwordChangeState.asStateFlow()

    private val _logoutState = MutableStateFlow<Resource<MessageResponse>?>(null)
    val logoutState: StateFlow<Resource<MessageResponse>?> = _logoutState.asStateFlow()

    private val _parentInfo = MutableStateFlow<ParentInfo?>(null)
    val parentInfo: StateFlow<ParentInfo?> = _parentInfo.asStateFlow()

    private val _parentInfoState = MutableStateFlow<Resource<ParentInfo>?>(null)
    val parentInfoState: StateFlow<Resource<ParentInfo>?> = _parentInfoState.asStateFlow()

    // ================================
    // FORMULAIRES
    // ================================
    var currentPasswordInput = mutableStateOf("")
        private set
    var newPasswordInput = mutableStateOf("")
        private set
    var confirmPasswordInput = mutableStateOf("")
        private set

    fun onCurrentPasswordChange(v: String) { currentPasswordInput.value = v }
    fun onNewPasswordChange(v: String) { newPasswordInput.value = v }
    fun onConfirmPasswordChange(v: String) { confirmPasswordInput.value = v }

    // ================================
    // FONCTIONS
    // ================================

    /**
     * Charger les informations du parent
     */
    fun fetchParentInfo() {
        _parentInfoState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.getParentProfil()
                if (response.isSuccessful && response.body() != null) {
                    val parentData = response.body()!!.data
                    _parentInfo.value = parentData
                    _parentInfoState.value = Resource.Success(parentData)
                } else {
                    _parentInfoState.value = Resource.Error("Impossible de charger le profil")
                }
            } catch (e: Exception) {
                _parentInfoState.value = Resource.Error("Erreur réseau")
            }
        }
    }

    /**
     * Pour la PREMIÈRE CONNEXION : changer le mot de passe sans ancien mot de passe
     */
    fun updatePassword() {
        val current = currentPasswordInput.value.trim()
        val new = newPasswordInput.value.trim()
        val confirm = confirmPasswordInput.value.trim()

        if (new.isEmpty() || confirm.isEmpty()) {
            _passwordChangeState.value = Resource.Error("Veuillez remplir tous les champs.")
            return
        }

        if (new != confirm) {
            _passwordChangeState.value = Resource.Error("La confirmation ne correspond pas au nouveau mot de passe.")
            return
        }

        _passwordChangeState.value = Resource.Loading

        viewModelScope.launch {
            try {
                // Pour la première connexion, on envoie un ancien mot de passe vide
                val request = ChangePasswordRequest(
                    currentPassword = current,      //
                    newPassword = new,
                    newPasswordConfirmation = confirm
                )
                val response = repository.changePassword(request)

                if (response.isSuccessful && response.body() != null) {
                    _passwordChangeState.value = Resource.Success(response.body()!!)
                    newPasswordInput.value = ""
                    confirmPasswordInput.value = ""
                } else {
                    val errorMsg = parseErrorMessage(response.errorBody()?.string())
                    _passwordChangeState.value = Resource.Error(errorMsg ?: "Échec de la modification.")
                }
            } catch (e: Exception) {
                _passwordChangeState.value = Resource.Error("Erreur réseau.")
            }
        }
    }

    /**
     *  Pour le CHANGEMENT VOLONTAIRE : changer le mot de passe avec ancien mot de passe
     */
    fun updatePasswordWithCurrent() {
        val current = currentPasswordInput.value.trim()
        val new = newPasswordInput.value.trim()
        val confirm = confirmPasswordInput.value.trim()

        if (current.isEmpty() || new.isEmpty() || confirm.isEmpty()) {
            _passwordChangeState.value = Resource.Error("Veuillez remplir tous les champs.")
            return
        }

        if (new != confirm) {
            _passwordChangeState.value = Resource.Error("La confirmation ne correspond pas au nouveau mot de passe.")
            return
        }

        _passwordChangeState.value = Resource.Loading

        viewModelScope.launch {
            try {
                val request = ChangePasswordRequest(
                    currentPassword = current,   // ✅ Utiliser les noms des paramètres
                    newPassword = new,
                    newPasswordConfirmation = confirm
                )
                val response = repository.changePassword(request)

                if (response.isSuccessful && response.body() != null) {
                    _passwordChangeState.value = Resource.Success(response.body()!!)
                    currentPasswordInput.value = ""
                    newPasswordInput.value = ""
                    confirmPasswordInput.value = ""
                } else {
                    val errorMsg = parseErrorMessage(response.errorBody()?.string())
                    _passwordChangeState.value = Resource.Error(errorMsg ?: "Échec de la modification.")
                }
            } catch (e: Exception) {
                _passwordChangeState.value = Resource.Error("Erreur réseau.")
            }
        }
    }

    /**
     * Déconnexion
     */
    fun logout(context: Context) {
        _logoutState.value = Resource.Loading
        viewModelScope.launch {
            try {
                val response = repository.logout()
                TokenManager(context).clearAll()
                if (response.isSuccessful) {
                    _logoutState.value = Resource.Success(response.body()!!)
                } else {
                    _logoutState.value = Resource.Success(MessageResponse("success", "Déconnexion effectuée."))
                }
            } catch (e: Exception) {
                TokenManager(context).clearAll()
                _logoutState.value = Resource.Success(MessageResponse("success", "Déconnexion locale effectuée."))
            }
        }
    }

    /**
     * Extraction du message d'erreur JSON
     */
    private fun parseErrorMessage(errorBody: String?): String? {
        return try {
            errorBody?.let { JSONObject(it).getString("message") }
        } catch (e: Exception) {
            null
        }
    }
}