package com.example.mobileapp_parent.ui.theme.navigation

sealed class Screen(val route: String) {
    // --- AUTHENTIFICATION ---
    object Login : Screen("login")
    object ChangePassword : Screen("change_password/{isFirstLogin}") {
        fun createRoute(isFirstLogin: Boolean = false) = "change_password/$isFirstLogin"
    }

    // --- PARENT / ACCUEIL ---
    object Dashboard : Screen("dashboard")
    object Annonces : Screen("annonces")
    object Profil : Screen("profil")

    // --- ROUTES RACINES POUR LA BOTTOM NAV ---
    object AbsencesRoot : Screen("absences_root")
    object FinanceRoot : Screen("finance_root")

    // --- ESPACE ÉLÈVE (Nécessite un ID d'élève en paramètre) ---
    object DetailsEnfant : Screen("enfant_details/{eleveId}") {
        fun createRoute(eleveId: Int) = "enfant_details/$eleveId"
    }
    object Notes : Screen("enfant_notes/{eleveId}") {
        fun createRoute(eleveId: Int) = "enfant_notes/$eleveId"
    }
    object Paiements : Screen("enfant_paiements/{eleveId}") {
        fun createRoute(eleveId: Int) = "enfant_paiements/$eleveId"
    }
    object Absences : Screen("enfant_absences/{eleveId}") {
        fun createRoute(eleveId: Int) = "enfant_absences/$eleveId"
    }
}