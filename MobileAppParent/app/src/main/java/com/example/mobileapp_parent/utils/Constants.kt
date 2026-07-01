package com.example.mobileapp_parent.utils

object Constants {
    //Port 8000 (php artisan serve) avec le suffixe /api/ requis
    const val BASE_URL = "http://10.0.2.2:9000/api/"
    //const val BASE_URL = "http://10.17.225.61:9000/api/"
    const val PREFS_NAME           = "suivi_scolaire_prefs"
    const val KEY_TOKEN            = "auth_token"
    const val KEY_PASSWORD_CHANGED = "password_changed"
}