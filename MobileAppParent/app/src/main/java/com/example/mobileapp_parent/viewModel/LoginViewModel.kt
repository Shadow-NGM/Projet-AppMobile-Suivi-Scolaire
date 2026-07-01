package com.example.mobileapp_parent.viewModel

import android.content.Context
import androidx.compose.runtime.mutableStateOf
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.mobileapp_parent.data.model.Auth.*
import com.example.mobileapp_parent.data.repository.ParentRepository
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.utils.TokenManager
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch
import org.json.JSONObject

class LoginViewModel(private val repository: ParentRepository) : ViewModel() {

    private val _loginState = MutableStateFlow<Resource<LoginResponse>?>(null)
    val loginState: StateFlow<Resource<LoginResponse>?> = _loginState.asStateFlow()

    // États locaux pour les champs du formulaire de saisie
    var emailInput = mutableStateOf("")
        private set
    var passwordInput = mutableStateOf("")
        private set

    fun onEmailChange(newValue: String) { emailInput.value = newValue }
    fun onPasswordChange(newValue: String) { passwordInput.value = newValue }

    fun login(context: Context) {
        val email = emailInput.value.trim()
        val password = passwordInput.value.trim()

        if (email.isEmpty() || password.isEmpty()) {
            _loginState.value = Resource.Error("Veuillez remplir tous les champs.")
            return
        }

        _loginState.value = Resource.Loading

        viewModelScope.launch {
            try {
                // 'password' mappé sur la propriété 'password' définie dans LoginRequest
                val request = LoginRequest(email = email, password = password)
                val response = repository.login(request)

                // Dans ton LoginViewModel.kt, remplace la section de connexion réussie par ceci :

                if (response.isSuccessful && response.body() != null) {
                    val body = response.body()!!

                    // Sauvegarde immédiate du Token
                    body.token?.let { token ->
                        TokenManager(context).saveToken(token)
                    }

                    // ✅ SAUVEGARDE DU STATUT POUR LA MAINACTIVITY
                    TokenManager(context).savePasswordChanged(body.passwordChanged)

                    _loginState.value = Resource.Success(body)
                } else {
                    val errorMsg = parseErrorMessage(response.errorBody()?.string())
                    _loginState.value = Resource.Error(errorMsg ?: "Identifiants incorrects.")
                }
            } catch (e: Exception) {
                _loginState.value = Resource.Error("Impossible de joindre le serveur. Vérifiez votre connexion.")
            }
        }
    }

    /**
     * Extraction propre du message d'erreur JSON renvoyé par Laravel
     */
    private fun parseErrorMessage(errorBody: String?): String? {
        return try {
            errorBody?.let { JSONObject(it).getString("message") }
        } catch (e: Exception) {
            null
        }
    }
}