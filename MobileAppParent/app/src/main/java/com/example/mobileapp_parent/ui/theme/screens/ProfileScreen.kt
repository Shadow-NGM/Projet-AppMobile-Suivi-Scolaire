package com.example.mobileapp_parent.ui.theme.screens

import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Lock
import androidx.compose.material.icons.filled.Logout
import androidx.compose.material.icons.filled.Person
import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import com.example.mobileapp_parent.ui.theme.components.BottomNavigationBar
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.ui.theme.navigation.Screen
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.viewModel.ProfileViewModel

@Composable
fun ProfileScreen(
    navController: NavHostController,
    viewModel: ProfileViewModel
) {
    val context = LocalContext.current
    val logoutState by viewModel.logoutState.collectAsStateWithLifecycle()
    val parentInfo by viewModel.parentInfo.collectAsStateWithLifecycle()
    val parentInfoState by viewModel.parentInfoState.collectAsStateWithLifecycle()

    // On Charge les infos du parent au démarrage
    LaunchedEffect(Unit) {
        viewModel.fetchParentInfo()
    }

    LaunchedEffect(logoutState) {
        if (logoutState is Resource.Success) {
            navController.navigate(Screen.Login.route) {
                popUpTo(0) { inclusive = true }
            }
        }
    }

    Scaffold(
        topBar = {
            TopBar(title = "Mon Profil")
        },
        bottomBar = {
            BottomNavigationBar(navController = navController)
        }
    ) { paddingValues ->
        Column(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues)
                .padding(16.dp),
            horizontalAlignment = Alignment.CenterHorizontally
        ) {
            when (parentInfoState) {
                is Resource.Loading -> {
                    CircularProgressIndicator(modifier = Modifier.size(50.dp))
                }
                is Resource.Error -> {
                    Text(
                        text = (parentInfoState as Resource.Error).message,
                        color = MaterialTheme.colorScheme.error
                    )
                }
                else -> {
                    // Avatar
                    Icon(
                        imageVector = Icons.Default.Person,
                        contentDescription = "Photo de profil",
                        modifier = Modifier.size(80.dp)
                    )

                    Spacer(modifier = Modifier.height(16.dp))

                    //  Nom du parent
                    Text(
                        text = "${parentInfo?.prenom ?: ""} ${parentInfo?.nom ?: "Parent"}",
                        style = MaterialTheme.typography.headlineSmall
                    )

                    Spacer(modifier = Modifier.height(4.dp))

                    // Affichage du mail (depuis ParentInfo)
                    Text(
                        text = parentInfo?.email ?: "email@exemple.com",
                        style = MaterialTheme.typography.bodyMedium,
                        color = MaterialTheme.colorScheme.onSurfaceVariant
                    )

                    // Affichage du numero de téléphone (depuis ParentInfo)
                    Text(
                        text = parentInfo?.telephone ?: "N/A",
                        style = MaterialTheme.typography.bodyMedium,
                        color = MaterialTheme.colorScheme.onSurfaceVariant
                    )
                }
            }

            Spacer(modifier = Modifier.height(32.dp))

            Divider()

            // Menu Modifier mot de passe
            // Dans ProfileScreen.kt, lorsque le parent clique sur "Modifier mot de passe"
            Card(
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(vertical = 8.dp)
                    .clickable {
                        // On navigation vers ChangePassword avec isFirstLogin = false
                        navController.navigate(Screen.ChangePassword.createRoute(false))
                    },
                elevation = CardDefaults.cardElevation(defaultElevation = 1.dp)
            ) {
                Row(
                    modifier = Modifier
                        .fillMaxWidth()
                        .padding(16.dp),
                    horizontalArrangement = Arrangement.SpaceBetween
                ) {
                    Row {
                        Icon(Icons.Default.Lock, contentDescription = null)
                        Spacer(modifier = Modifier.width(12.dp))
                        Text("Modifier mot de passe")
                    }
                    Text("➜")
                }
            }

            // Menu de déconnexion
            Card(
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(vertical = 8.dp),
                elevation = CardDefaults.cardElevation(defaultElevation = 1.dp),
                colors = CardDefaults.cardColors(
                    containerColor = MaterialTheme.colorScheme.errorContainer
                )
            ) {
                Row(
                    modifier = Modifier
                        .fillMaxWidth()
                        .padding(16.dp)
                        .clickable { viewModel.logout(context) },
                    horizontalArrangement = Arrangement.SpaceBetween
                ) {
                    Row {
                        Icon(
                            Icons.Default.Logout,
                            contentDescription = null,
                            tint = MaterialTheme.colorScheme.error
                        )
                        Spacer(modifier = Modifier.width(12.dp))
                        Text(
                            "Se déconnecter",
                            color = MaterialTheme.colorScheme.error
                        )
                    }
                    Text("➜", color = MaterialTheme.colorScheme.error)
                }
            }
        }
    }
}