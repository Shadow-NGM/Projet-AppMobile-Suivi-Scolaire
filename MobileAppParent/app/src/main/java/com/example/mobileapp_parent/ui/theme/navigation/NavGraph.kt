package com.example.mobileapp_parent.ui.theme.navigation

import androidx.compose.runtime.Composable
import androidx.compose.ui.platform.LocalContext
import androidx.lifecycle.viewmodel.compose.viewModel
import androidx.lifecycle.viewmodel.viewModelFactory
import androidx.navigation.NavHostController
import androidx.navigation.NavType
import androidx.navigation.compose.NavHost
import androidx.navigation.compose.composable
import androidx.navigation.navArgument
import com.example.mobileapp_parent.MainApplication
import com.example.mobileapp_parent.ui.theme.screens.*
import com.example.mobileapp_parent.viewModel.*

@Composable
fun NavGraph(
    navController: NavHostController,
    startDestination: String
) {
    val context = LocalContext.current.applicationContext as MainApplication
    val repository = context.parentRepository

    val factory = viewModelFactory {
        addInitializer(LoginViewModel::class) { LoginViewModel(repository) }
        addInitializer(DashboardViewModel::class) { DashboardViewModel(repository) }
        addInitializer(NotesViewModel::class) { NotesViewModel(repository) }
        addInitializer(AbsencesViewModel::class) { AbsencesViewModel(repository) }
        addInitializer(PaiementsViewModel::class) { PaiementsViewModel(repository) }
        addInitializer(AnnoncesViewModel::class) { AnnoncesViewModel(repository) }
        addInitializer(ProfileViewModel::class) { ProfileViewModel(repository) }
        addInitializer(AbsencesGlobalViewModel::class) { AbsencesGlobalViewModel(repository) }
        addInitializer(FinanceGlobalViewModel::class) { FinanceGlobalViewModel(repository) }
        addInitializer(NotificationViewModel::class) { NotificationViewModel(repository) }
    }

    NavHost(
        navController = navController,
        startDestination = startDestination
    ) {
        // --- LOGIN (SANS BOTTOM NAV) ---
        composable(Screen.Login.route) {
            val viewModel: LoginViewModel = viewModel(factory = factory)
            LoginScreen(navController = navController, viewModel = viewModel)
        }

        // --- CHANGE PASSWORD (SANS BOTTOM NAV) ---
        composable(
            route = Screen.ChangePassword.route,
            arguments = listOf(navArgument("isFirstLogin") { type = NavType.BoolType })
        ) { backStackEntry ->
            val isFirstLogin = backStackEntry.arguments?.getBoolean("isFirstLogin") ?: false
            val viewModel: ProfileViewModel = viewModel(factory = factory)
            ChangePasswordScreen(
                navController = navController,
                viewModel = viewModel,
                isFirstLogin = isFirstLogin
            )
        }

        // --- ACCUEIL (AVEC BOTTOM NAV) ---
        composable(Screen.Dashboard.route) {
            val viewModel: DashboardViewModel = viewModel(factory = factory)
            val profileViewModel: ProfileViewModel = viewModel(factory = factory)
            val notificationViewModel: NotificationViewModel = viewModel(factory = factory)
            DashboardScreen(
                navController = navController,
                viewModel = viewModel,
                profileViewModel = profileViewModel,
                notificationViewModel = notificationViewModel
            )
        }

        // --- ANNONCES (AVEC BOTTOM NAV) ---
        composable(Screen.Annonces.route) {
            val viewModel: AnnoncesViewModel = viewModel(factory = factory)
            AnnoncesScreen(
                navController = navController,
                viewModel = viewModel
            )
        }

        // --- ABSENCES (AVEC BOTTOM NAV) ---
        composable(Screen.AbsencesRoot.route) {
            val viewModel: AbsencesGlobalViewModel = viewModel(factory = factory)
            AbsencesRootScreen(navController = navController, viewModel = viewModel)
        }

        // --- FINANCE (AVEC BOTTOM NAV) ---
        composable(Screen.FinanceRoot.route) {
            val viewModel: FinanceGlobalViewModel = viewModel(factory = factory)
            FinanceRootScreen(navController = navController, viewModel = viewModel)
        }

        // --- PROFIL (AVEC BOTTOM NAV) ---
        composable(Screen.Profil.route) {
            val viewModel: ProfileViewModel = viewModel(factory = factory)
            ProfileScreen(
                navController = navController,
                viewModel = viewModel
            )
        }

        // --- DÉTAILS ENFANT (SANS BOTTOM NAV) ---
        composable(
            route = Screen.DetailsEnfant.route,
            arguments = listOf(navArgument("eleveId") { type = NavType.IntType })
        ) { backStackEntry ->
            val eleveId = backStackEntry.arguments?.getInt("eleveId") ?: return@composable
            val viewModel: DashboardViewModel = viewModel(factory = factory)
            DetailsEnfantScreen(
                navController = navController,
                viewModel = viewModel,
                eleveId = eleveId
            )
        }

        // --- NOTES (SANS BOTTOM NAV) ---
        composable(
            route = Screen.Notes.route,
            arguments = listOf(navArgument("eleveId") { type = NavType.IntType })
        ) { backStackEntry ->
            val eleveId = backStackEntry.arguments?.getInt("eleveId") ?: return@composable
            val viewModel: NotesViewModel = viewModel(factory = factory)
            NotesScreen(
                navController = navController,
                viewModel = viewModel,
                eleveId = eleveId
            )
        }

        // --- PAIEMENTS (SANS BOTTOM NAV) ---
        composable(
            route = Screen.Paiements.route,
            arguments = listOf(navArgument("eleveId") { type = NavType.IntType })
        ) { backStackEntry ->
            val eleveId = backStackEntry.arguments?.getInt("eleveId") ?: return@composable
            val viewModel: PaiementsViewModel = viewModel(factory = factory)
            PaiementsScreen(
                navController = navController,
                viewModel = viewModel,
                eleveId = eleveId
            )
        }

        // --- ABSENCES ENFANT (SANS BOTTOM NAV) ---
        composable(
            route = Screen.Absences.route,
            arguments = listOf(navArgument("eleveId") { type = NavType.IntType })
        ) { backStackEntry ->
            val eleveId = backStackEntry.arguments?.getInt("eleveId") ?: return@composable
            val viewModel: AbsencesViewModel = viewModel(factory = factory)
            AbsencesScreen(
                navController = navController,
                viewModel = viewModel,
                eleveId = eleveId
            )
        }
    }
}