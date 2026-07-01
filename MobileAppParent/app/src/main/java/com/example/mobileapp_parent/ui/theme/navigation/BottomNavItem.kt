package com.example.mobileapp_parent.ui.theme.navigation

import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.*
import androidx.compose.ui.graphics.vector.ImageVector

sealed class BottomNavItem(
    val route: String,
    val icon: ImageVector,
    val label: String
) {
    object Accueil : BottomNavItem(
        route = Screen.Dashboard.route,
        icon = Icons.Default.Home,
        label = "Accueil"
    )
    object Annonces : BottomNavItem(
        route = Screen.Annonces.route,
        icon = Icons.Default.Notifications,
        label = "Annonces"
    )
    object Absences : BottomNavItem(
        route = "absences_root",  // Route spéciale
        icon = Icons.Default.Warning,
        label = "Absences"
    )
    object Finance : BottomNavItem(
        route = "finance_root",    // Route spéciale
        icon = Icons.Default.AttachMoney,
        label = "Finance"
    )
    object Profil : BottomNavItem(
        route = Screen.Profil.route,
        icon = Icons.Default.Person,
        label = "Profil"
    )

    companion object {
        val items = listOf(
            Accueil, Annonces, Absences, Finance, Profil
        )
    }
}