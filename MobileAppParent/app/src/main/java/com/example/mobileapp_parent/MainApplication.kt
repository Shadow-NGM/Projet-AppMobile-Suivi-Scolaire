package com.example.mobileapp_parent

import android.app.Application
import com.example.mobileapp_parent.data.remote.RetrofitClient
import com.example.mobileapp_parent.data.repository.ParentRepository

class MainApplication : Application() {

    /**
     * Instance unique du dépôt (Repository) accessible depuis toute l'application.
     * Elle utilise RetrofitClient pour s'assurer que l'intercepteur de sécurité (AuthInterceptor)
     * injecte automatiquement le token Sanctum à chaque requête.
     */
    val parentRepository: ParentRepository by lazy {
        ParentRepository(RetrofitClient.getApiService(this))
    }
}