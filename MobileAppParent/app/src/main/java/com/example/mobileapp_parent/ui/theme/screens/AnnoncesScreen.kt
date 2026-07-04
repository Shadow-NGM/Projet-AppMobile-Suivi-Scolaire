package com.example.mobileapp_parent.ui.theme.screens

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import com.example.mobileapp_parent.ui.theme.components.AnnonceCard
import com.example.mobileapp_parent.ui.theme.components.BottomNavigationBar
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.ui.theme.navigation.Screen
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.viewModel.AnnoncesViewModel

@Composable
fun AnnoncesScreen(
    navController: NavHostController,
    viewModel: AnnoncesViewModel
) {
    val annoncesState by viewModel.annoncesState.collectAsStateWithLifecycle()

    LaunchedEffect(Unit) {
        viewModel.fetchAnnonces()
    }

    Scaffold(
        topBar = {
            TopBar(
                title = "Annonces École",
                onBackClick = {
                    navController.navigate(Screen.Dashboard.route) {
                        popUpTo(Screen.Dashboard.route) { inclusive = false }
                        launchSingleTop = true
                    }
                }
            )
        },
        bottomBar = {
            BottomNavigationBar(navController = navController)
        }
    ) { paddingValues ->
        Box(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues)
        ) {
            when (annoncesState) {
                null, is Resource.Loading -> {
                    CircularProgressIndicator(modifier = Modifier.align(Alignment.Center))
                }
                is Resource.Error -> {
                    Text(
                        text = (annoncesState as Resource.Error).message,
                        color = MaterialTheme.colorScheme.error,
                        modifier = Modifier.align(Alignment.Center)
                    )
                }
                is Resource.Success -> {
                    val annonces = (annoncesState as Resource.Success).data.data
                    if (annonces.isEmpty()) {
                        Text("Aucune annonce publiée.", modifier = Modifier.align(Alignment.Center))
                    } else {
                        LazyColumn(
                            modifier = Modifier.fillMaxSize(),
                            contentPadding = PaddingValues(16.dp),
                            verticalArrangement = Arrangement.spacedBy(12.dp)
                        ) {
                            items(annonces) { annonce ->
                                AnnonceCard(
                                    annonce = annonce,
                                    onMarkAsReadClick = {
                                        if (!annonce.lu) viewModel.marquerCommeLue(annonce.id)
                                    }
                                )
                            }
                        }
                    }
                }
            }
        }
    }
}