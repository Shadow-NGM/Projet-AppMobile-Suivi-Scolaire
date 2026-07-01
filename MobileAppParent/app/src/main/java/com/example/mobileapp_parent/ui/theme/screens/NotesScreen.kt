package com.example.mobileapp_parent.ui.theme.screens

import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import com.example.mobileapp_parent.ui.theme.components.NoteCard
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.viewModel.NotesViewModel

@Composable
fun NotesScreen(
    navController: NavHostController,
    viewModel: NotesViewModel,
    eleveId: Int
) {
    val notesState by viewModel.notesState.collectAsStateWithLifecycle()
    var selectedTrimestreKey by remember { mutableStateOf("1") }

    LaunchedEffect(eleveId) {
        viewModel.fetchNotes(eleveId)
    }

    Scaffold(
        topBar = {
            TopBar(
                title = "Relevé de Notes",
                onBackClick = { navController.popBackStack() }
            )
        }
    ) { paddingValues ->
        Box(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues)
        ) {
            when (notesState) {
                null, is Resource.Loading -> {
                    CircularProgressIndicator(modifier = Modifier.align(Alignment.Center))
                }
                is Resource.Error -> {
                    Text(
                        text = (notesState as Resource.Error).message,
                        color = MaterialTheme.colorScheme.error,
                        modifier = Modifier.align(Alignment.Center)
                    )
                }
                is Resource.Success -> {
                    val trimestresData = (notesState as Resource.Success).data.data
                    val availableKeys = trimestresData.keys.toList().sorted()

                    if (availableKeys.isEmpty()) {
                        Text("Aucun trimestre disponible.", modifier = Modifier.align(Alignment.Center))
                    } else {
                        if (!availableKeys.contains(selectedTrimestreKey)) {
                            selectedTrimestreKey = availableKeys.first()
                        }

                        Column(modifier = Modifier.fillMaxSize()) {
                            TabRow(selectedTabIndex = availableKeys.indexOf(selectedTrimestreKey)) {
                                availableKeys.forEach { key ->
                                    Tab(
                                        selected = selectedTrimestreKey == key,
                                        onClick = { selectedTrimestreKey = key },
                                        text = { Text("Trimestre $key") }
                                    )
                                }
                            }

                            val currentGroup = trimestresData[selectedTrimestreKey]
                            if (currentGroup != null) {
                                LazyColumn(
                                    modifier = Modifier.fillMaxSize(),
                                    contentPadding = PaddingValues(16.dp),
                                    verticalArrangement = Arrangement.spacedBy(8.dp)
                                ) {
                                    item {
                                        Card(
                                            modifier = Modifier.fillMaxWidth().padding(bottom = 8.dp),
                                            colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.primaryContainer)
                                        ) {
                                            Row(
                                                modifier = Modifier.padding(16.dp).fillMaxWidth(),
                                                horizontalArrangement = Arrangement.SpaceBetween
                                            ) {
                                                Text("Moyenne Périodique", style = MaterialTheme.typography.titleMedium)
                                                Text("${currentGroup.moyenneTrimestre} / 10", style = MaterialTheme.typography.titleLarge)
                                            }
                                        }
                                    }

                                    items(currentGroup.details) { note ->
                                        NoteCard(note = note)
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}