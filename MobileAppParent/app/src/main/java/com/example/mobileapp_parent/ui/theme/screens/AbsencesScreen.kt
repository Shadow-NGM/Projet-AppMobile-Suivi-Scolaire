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
import com.example.mobileapp_parent.ui.theme.components.AbsenceCard
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.viewModel.AbsencesViewModel

@Composable
fun AbsencesScreen(
    navController: NavHostController,
    viewModel: AbsencesViewModel,
    eleveId: Int
) {
    val absencesState by viewModel.absencesState.collectAsStateWithLifecycle()

    LaunchedEffect(eleveId) {
        viewModel.fetchAbsences(eleveId)
    }

    Scaffold(
        topBar = {
            TopBar(
                title = "Suivi des Absences",
                onBackClick = { navController.popBackStack() }
            )
        }
    ) { paddingValues ->
        Box(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues)
        ) {
            when (absencesState) {
                null, is Resource.Loading -> {
                    CircularProgressIndicator(modifier = Modifier.align(Alignment.Center))
                }
                is Resource.Error -> {
                    Text(
                        text = (absencesState as Resource.Error).message,
                        color = MaterialTheme.colorScheme.error,
                        modifier = Modifier.align(Alignment.Center)
                    )
                }
                is Resource.Success -> {
                    val absences = (absencesState as Resource.Success).data.data
                    if (absences.isEmpty()) {
                        Text("Aucune absence signalée.", modifier = Modifier.align(Alignment.Center))
                    } else {
                        LazyColumn(
                            modifier = Modifier.fillMaxSize(),
                            contentPadding = PaddingValues(16.dp),
                            verticalArrangement = Arrangement.spacedBy(8.dp)
                        ) {
                            items(absences) { absence ->
                                AbsenceCard(absence = absence)
                            }
                        }
                    }
                }
            }
        }
    }
}