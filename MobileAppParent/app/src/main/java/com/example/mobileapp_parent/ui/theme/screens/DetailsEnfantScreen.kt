package com.example.mobileapp_parent.ui.theme.screens

import androidx.compose.foundation.Image
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.foundation.verticalScroll
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Person
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import coil.compose.rememberAsyncImagePainter
import coil.request.ImageRequest
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.ui.theme.navigation.Screen
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.viewModel.DashboardViewModel

@Composable
fun DetailsEnfantScreen(
    navController: NavHostController,
    viewModel: DashboardViewModel,
    eleveId: Int
) {
    // ================================
    // ÉTATS LOCAUX
    // ================================
    val context = LocalContext.current
    val resumeState by viewModel.resumeState.collectAsStateWithLifecycle()

    // ✅ Trimestre sélectionné (défaut: 1)
    var selectedTrimestre by remember { mutableStateOf(1) }

    // ================================
    // CHARGEMENT DES DONNÉES
    // ================================
    // ✅ Recharger quand l'élève ou le trimestre change
    LaunchedEffect(eleveId, selectedTrimestre) {
        viewModel.fetchResumeEnfant(eleveId, selectedTrimestre)
    }

    // ================================
    // UI
    // ================================
    Scaffold(
        topBar = {
            TopBar(
                title = "Fiche Élève",
                onBackClick = { navController.popBackStack() }
            )
        }
    ) { paddingValues ->
        Box(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues)
        ) {
            when (resumeState) {
                // --- CHARGEMENT ---
                is Resource.Loading -> {
                    CircularProgressIndicator(
                        modifier = Modifier.align(Alignment.Center)
                    )
                }

                // --- ERREUR ---
                is Resource.Error -> {
                    Text(
                        text = (resumeState as Resource.Error).message,
                        color = MaterialTheme.colorScheme.error,
                        modifier = Modifier
                            .align(Alignment.Center)
                            .padding(16.dp)
                    )
                }

                // --- SUCCÈS ---
                is Resource.Success -> {
                    val resumeData = (resumeState as Resource.Success).data.data
                    val student = resumeData.eleve
                    val stats = resumeData.statistiques

                    Column(
                        modifier = Modifier
                            .fillMaxSize()
                            .verticalScroll(rememberScrollState())
                            .padding(16.dp),
                        verticalArrangement = Arrangement.spacedBy(16.dp)
                    ) {
                        // --------------------------------------------
                        // 1. CARTE ÉLÈVE AVEC PHOTO
                        // --------------------------------------------
                        Card(modifier = Modifier.fillMaxWidth()) {
                            Row(
                                modifier = Modifier.padding(16.dp),
                                verticalAlignment = Alignment.CenterVertically,
                                horizontalArrangement = Arrangement.spacedBy(12.dp)
                            ) {
                                // Photo
                                Box(
                                    modifier = Modifier
                                        .size(80.dp)
                                        .clip(CircleShape)
                                ) {
                                    if (!resumeData.photoUrl.isNullOrEmpty()) {
                                        Image(
                                            painter = rememberAsyncImagePainter(
                                                model = ImageRequest.Builder(context)
                                                    .data(resumeData.photoUrl)
                                                    .crossfade(true)
                                                    .build()
                                            ),
                                            contentDescription = "Photo de ${student.prenom}",
                                            modifier = Modifier.fillMaxSize(),
                                            contentScale = ContentScale.Crop
                                        )
                                    } else {
                                        Icon(
                                            imageVector = Icons.Default.Person,
                                            contentDescription = "Photo par défaut",
                                            modifier = Modifier.fillMaxSize(),
                                            tint = MaterialTheme.colorScheme.onSurfaceVariant
                                        )
                                    }
                                }

                                // Infos
                                Column {
                                    Text(
                                        text = "${student.prenom} ${student.nom.uppercase()}",
                                        style = MaterialTheme.typography.headlineSmall
                                    )
                                    Text(
                                        text = "Classe : ${student.classe}",
                                        style = MaterialTheme.typography.bodyLarge,
                                        color = MaterialTheme.colorScheme.onSurfaceVariant
                                    )
                                }
                            }
                        }

                        // --------------------------------------------
                        // 2. SÉLECTEUR DE TRIMESTRE
                        // --------------------------------------------
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.spacedBy(8.dp)
                        ) {
                            FilterChip(
                                selected = selectedTrimestre == 1,
                                onClick = { selectedTrimestre = 1 },
                                label = { Text("Trimestre 1") },
                                modifier = Modifier.weight(1f)
                            )
                            FilterChip(
                                selected = selectedTrimestre == 2,
                                onClick = { selectedTrimestre = 2 },
                                label = { Text("Trimestre 2") },
                                modifier = Modifier.weight(1f)
                            )
                            FilterChip(
                                selected = selectedTrimestre == 3,
                                onClick = { selectedTrimestre = 3 },
                                label = { Text("Trimestre 3") },
                                modifier = Modifier.weight(1f)
                            )
                        }

                        // --------------------------------------------
                        // 3. STATISTIQUES
                        // --------------------------------------------
                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.spacedBy(8.dp)
                        ) {
                            // Moyenne
                            Card(modifier = Modifier.weight(1f)) {
                                Column(
                                    modifier = Modifier.padding(12.dp),
                                    horizontalAlignment = Alignment.CenterHorizontally
                                ) {
                                    Text("Moyenne", style = MaterialTheme.typography.labelMedium)
                                    Text(
                                        "${stats.moyenneGenerale}/10",
                                        style = MaterialTheme.typography.titleMedium,
                                        color = MaterialTheme.colorScheme.primary
                                    )
                                }
                            }


                            // Rang
                            Card(modifier = Modifier.weight(1f)) {
                                Column(
                                    modifier = Modifier.padding(12.dp),
                                    horizontalAlignment = Alignment.CenterHorizontally
                                ) {
                                    Text("Rang", style = MaterialTheme.typography.labelMedium)
                                    Text(
                                        stats.rang,
                                        style = MaterialTheme.typography.titleMedium
                                    )
                                }
                            }

                            // Moyenne annuelle (moyenne des 3 trimestres)
                            Card(modifier = Modifier.weight(1f)) {
                                Column(modifier = Modifier.padding(12.dp), horizontalAlignment = Alignment.CenterHorizontally) {
                                    Text("Annuelle", style = MaterialTheme.typography.labelSmall)
                                    if (stats.moyenneAnnuelle != null) {
                                        Text("${stats.moyenneAnnuelle}/10", style = MaterialTheme.typography.titleMedium, color = MaterialTheme.colorScheme.primary)
                                    } else {
                                        Text("En attente", style = MaterialTheme.typography.bodySmall, color = MaterialTheme.colorScheme.onSurfaceVariant)
                                    }
                                }
                            }

                            // Absences
                            Card(modifier = Modifier.weight(1f)) {
                                Column(
                                    modifier = Modifier.padding(12.dp),
                                    horizontalAlignment = Alignment.CenterHorizontally
                                ) {
                                    Text("Absences", style = MaterialTheme.typography.labelMedium)
                                    Text(
                                        "${stats.totalAbsences} j",
                                        style = MaterialTheme.typography.titleMedium,
                                        color = MaterialTheme.colorScheme.error
                                    )
                                }
                            }
                        }

                        // --------------------------------------------
                        // 4. BOUTONS DE NAVIGATION
                        // --------------------------------------------
                        Text(
                            "Consulter les modules",
                            style = MaterialTheme.typography.titleMedium
                        )

                        Row(
                            modifier = Modifier.fillMaxWidth(),
                            horizontalArrangement = Arrangement.spacedBy(8.dp)
                        ) {
                            Button(
                                onClick = { navController.navigate(Screen.Notes.createRoute(eleveId)) },
                                modifier = Modifier.weight(1f)
                            ) {
                                Text("Notes")
                            }
                            Button(
                                onClick = { navController.navigate(Screen.Absences.createRoute(eleveId)) },
                                modifier = Modifier.weight(1f)
                            ) {
                                Text("Absences")
                            }
                            Button(
                                onClick = { navController.navigate(Screen.Paiements.createRoute(eleveId)) },
                                modifier = Modifier.weight(1f)
                            ) {
                                Text("Finance")
                            }
                        }

                        // --------------------------------------------
                        // 5. DERNIÈRES NOTES
                        // --------------------------------------------
                        Text(
                            "Dernières évaluations",
                            style = MaterialTheme.typography.titleMedium
                        )

                        if (resumeData.dernieresNotes.isEmpty()) {
                            Text(
                                "Aucune note enregistrée récemment.",
                                style = MaterialTheme.typography.bodyMedium
                            )
                        } else {
                            resumeData.dernieresNotes.forEach { note ->
                                Card(
                                    modifier = Modifier.fillMaxWidth(),
                                    colors = CardDefaults.cardColors(
                                        containerColor = MaterialTheme.colorScheme.surfaceVariant
                                    )
                                ) {
                                    Row(
                                        modifier = Modifier
                                            .padding(12.dp)
                                            .fillMaxWidth(),
                                        horizontalArrangement = Arrangement.SpaceBetween
                                    ) {
                                        Text(
                                            note.matiere,
                                            style = MaterialTheme.typography.bodyLarge
                                        )
                                        Text(
                                            "${note.note} / ${note.baremeMax}",
                                            style = MaterialTheme.typography.titleMedium,
                                            color = MaterialTheme.colorScheme.primary
                                        )
                                    }
                                }
                            }
                        }
                    }
                }

                // --- ÉTAT INITIAL ---
                null -> {
                    // Ne rien afficher
                }
            }
        }
    }
}