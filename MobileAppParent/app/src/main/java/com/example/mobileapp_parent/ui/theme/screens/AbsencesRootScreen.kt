package com.example.mobileapp_parent.ui.theme.screens

import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Person
import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import com.example.mobileapp_parent.ui.theme.components.BottomNavigationBar
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.ui.theme.*
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.viewModel.AbsenceGlobal
import com.example.mobileapp_parent.viewModel.AbsencesGlobalViewModel

@Composable
fun AbsencesRootScreen(
    navController: NavHostController,
    viewModel: AbsencesGlobalViewModel
) {
    val absencesState by viewModel.absencesState.collectAsStateWithLifecycle()

    LaunchedEffect(Unit) {
        viewModel.fetchAllAbsences()
    }

    Scaffold(
        topBar = {
            TopBar(title = "Absences")
        },
        bottomBar = {
            BottomNavigationBar(navController = navController)
        }
    ) { paddingValues ->
        Box(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues)
                .background(DarkBgPrimary)
        ) {
            when (absencesState) {
                null, is Resource.Loading -> {
                    CircularProgressIndicator(
                        modifier = Modifier.align(Alignment.Center),
                        color = BlueAccent
                    )
                }
                is Resource.Error -> {
                    Text(
                        text = (absencesState as Resource.Error).message,
                        color = Error,
                        modifier = Modifier.align(Alignment.Center)
                    )
                }
                is Resource.Success -> {
                    val data = (absencesState as Resource.Success).data
                    val groupedAbsences = data.groupBy { it.eleve }

                    if (groupedAbsences.isEmpty()) {
                        Text(
                            text = "Aucune absence signalée",
                            color = TextSecondary,
                            modifier = Modifier.align(Alignment.Center)
                        )
                    } else {
                        LazyColumn(
                            modifier = Modifier.fillMaxSize(),
                            contentPadding = PaddingValues(16.dp),
                            verticalArrangement = Arrangement.spacedBy(16.dp)
                        ) {
                            // ✅ Statistiques globales
                            item {
                                val total = data.size
                                val justifiees = data.count { it.justifie }
                                val nonJustifiees = total - justifiees

                                Card(
                                    modifier = Modifier.fillMaxWidth(),
                                    colors = CardDefaults.cardColors(
                                        containerColor = DarkCard
                                    ),
                                    shape = MaterialTheme.shapes.medium
                                ) {
                                    Row(
                                        modifier = Modifier
                                            .fillMaxWidth()
                                            .padding(16.dp),
                                        horizontalArrangement = Arrangement.SpaceEvenly
                                    ) {
                                        StatBadge(
                                            label = "Total",
                                            value = total.toString(),
                                            color = BlueAccent
                                        )
                                        StatBadge(
                                            label = "Justifiées",
                                            value = justifiees.toString(),
                                            color = Success
                                        )
                                        StatBadge(
                                            label = "Non justifiées",
                                            value = nonJustifiees.toString(),
                                            color = Error
                                        )
                                    }
                                }
                            }

                            // ✅ Absences par enfant
                            groupedAbsences.forEach { (eleve, absences) ->
                                item {
                                    Card(
                                        modifier = Modifier.fillMaxWidth(),
                                        colors = CardDefaults.cardColors(
                                            containerColor = DarkCard
                                        ),
                                        shape = MaterialTheme.shapes.medium
                                    ) {
                                        Column(
                                            modifier = Modifier.padding(16.dp)
                                        ) {
                                            // En-tête enfant
                                            Row(
                                                verticalAlignment = Alignment.CenterVertically,
                                                horizontalArrangement = Arrangement.spacedBy(10.dp)
                                            ) {
                                                Box(
                                                    modifier = Modifier
                                                        .size(36.dp)
                                                        .clip(MaterialTheme.shapes.small)
                                                        .background(BluePrimary)
                                                ) {
                                                    Icon(
                                                        imageVector = Icons.Default.Person,
                                                        contentDescription = null,
                                                        tint = TextPrimary,
                                                        modifier = Modifier
                                                            .fillMaxSize()
                                                            .padding(4.dp)
                                                    )
                                                }
                                                Text(
                                                    text = "${eleve.prenom} ${eleve.nom}",
                                                    style = MaterialTheme.typography.titleSmall,
                                                    color = TextPrimary,
                                                    fontWeight = FontWeight.SemiBold
                                                )
                                            }

                                            Spacer(modifier = Modifier.height(8.dp))

                                            // Liste des absences
                                            absences.forEach { absence ->
                                                AbsenceItem(absence = absence)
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
    }
}

@Composable
private fun StatBadge(
    label: String,
    value: String,
    color: Color
) {
    Column(horizontalAlignment = Alignment.CenterHorizontally) {
        Text(
            text = value,
            style = MaterialTheme.typography.titleMedium,
            color = color,
            fontWeight = FontWeight.Bold
        )
        Text(
            text = label,
            style = MaterialTheme.typography.labelSmall,
            color = TextSecondary
        )
    }
}

@Composable
private fun AbsenceItem(absence: AbsenceGlobal) {
    Row(
        modifier = Modifier
            .fillMaxWidth()
            .padding(vertical = 4.dp),
        horizontalArrangement = Arrangement.SpaceBetween
    ) {
        Column {
            Text(
                text = absence.dateAbsence,
                style = MaterialTheme.typography.bodySmall,
                color = TextPrimary
            )
            Text(
                text = absence.motif ?: "Aucun motif",
                style = MaterialTheme.typography.labelSmall,
                color = TextSecondary
            )
        }
        Text(
            text = if (absence.justifie) "✅ Justifié" else "❌ Non justifié",
            style = MaterialTheme.typography.labelSmall,
            color = if (absence.justifie) Success else Error
        )
    }
}