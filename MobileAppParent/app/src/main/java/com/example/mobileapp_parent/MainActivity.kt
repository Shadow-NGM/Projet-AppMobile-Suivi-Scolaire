package com.example.mobileapp_parent

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Surface
import androidx.compose.ui.Modifier
import androidx.navigation.compose.rememberNavController
import com.example.mobileapp_parent.ui.theme.MobileAppParentTheme
import com.example.mobileapp_parent.ui.theme.navigation.NavGraph
import com.example.mobileapp_parent.ui.theme.navigation.Screen
import com.example.mobileapp_parent.utils.TokenManager

class MainActivity : ComponentActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        val tokenManager = TokenManager(this)

        // Logique d'allumage stricte :
        // 1. Pas connecté -> Login
        // 2. Connecté mais premier login (password non changé) -> ChangePassword
        // 3. Connecté et mot de passe à jour -> Dashboard
        val startRoute = when {
            !tokenManager.isLoggedIn()       -> Screen.Login.route
            !tokenManager.isPasswordChanged() -> Screen.ChangePassword.route
            else                              -> Screen.Dashboard.route
        }

        setContent {
            MobileAppParentTheme {
                Surface(
                    modifier = Modifier.fillMaxSize(),
                    color = MaterialTheme.colorScheme.background
                ) {
                    val navController = rememberNavController()
                    NavGraph(
                        navController = navController,
                        startDestination = startRoute
                    )
                }
            }
        }
    }
}