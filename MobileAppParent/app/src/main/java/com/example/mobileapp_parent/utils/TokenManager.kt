package com.example.mobileapp_parent.utils

import android.content.Context
import android.content.SharedPreferences

class TokenManager(context: Context) {
    private val prefs: SharedPreferences = context.getSharedPreferences(
        Constants.PREFS_NAME,
        Context.MODE_PRIVATE
    )

    // ---- Token Sanctum ----
    fun saveToken(token: String) {
        prefs.edit().putString(Constants.KEY_TOKEN, token).apply()
    }

    fun getTokenSync(): String? = prefs.getString(Constants.KEY_TOKEN, null)

    fun clearToken() {
        prefs.edit().remove(Constants.KEY_TOKEN).apply()
    }

    // ---- Password Changed Statut ----
    fun savePasswordChanged(value: Boolean) {
        prefs.edit().putBoolean(Constants.KEY_PASSWORD_CHANGED, value).apply()
    }

    fun isPasswordChanged(): Boolean {
        return prefs.getBoolean(Constants.KEY_PASSWORD_CHANGED, false)
    }

    // ---- Session active ----
    fun isLoggedIn(): Boolean = getTokenSync() != null

    // ---- Nettoyage global (utilisé au logout) ----
    fun clearAll() {
        prefs.edit().clear().apply()
    }
}