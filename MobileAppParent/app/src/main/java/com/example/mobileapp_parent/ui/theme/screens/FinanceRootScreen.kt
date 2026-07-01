package com.example.mobileapp_parent.ui.theme.screens

import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.Image
import androidx.compose.foundation.background
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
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
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import coil.compose.rememberAsyncImagePainter
import coil.request.ImageRequest
import com.example.mobileapp_parent.ui.theme.components.BottomNavigationBar
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.ui.theme.*
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.viewModel.FinanceGlobalViewModel

@Composable
fun FinanceRootScreen(
    navController: NavHostController,
    viewModel: FinanceGlobalViewModel
) {
    val context = LocalContext.current
    val financeState by viewModel.financeState.collectAsStateWithLifecycle()

    LaunchedEffect(Unit) {
        viewModel.fetchAllFinances()
    }

    Scaffold(
        topBar = {
            TopBar(title = "Finance")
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
            when (financeState) {
                null, is Resource.Loading -> {
                    CircularProgressIndicator(
                        modifier = Modifier.align(Alignment.Center),
                        color = BlueAccent
                    )
                }
                is Resource.Error -> {
                    Text(
                        text = (financeState as Resource.Error).message,
                        color = Error,
                        modifier = Modifier.align(Alignment.Center)
                    )
                }
                is Resource.Success -> {
                    val data = (financeState as Resource.Success).data

                    if (data.isEmpty()) {
                        Text(
                            text = "Aucune information financière",
                            color = TextSecondary,
                            modifier = Modifier.align(Alignment.Center)
                        )
                    } else {
                        LazyColumn(
                            modifier = Modifier.fillMaxSize(),
                            contentPadding = PaddingValues(16.dp),
                            verticalArrangement = Arrangement.spacedBy(16.dp)
                        ) {
                            // ✅ Récapitulatif global
                            item {
                                val totalScolarite = data.sumOf { it.fraisScolariteTotal }
                                val totalPaye = data.sumOf { it.totalPaye }
                                val totalReste = totalScolarite - totalPaye

                                Card(
                                    modifier = Modifier.fillMaxWidth(),
                                    colors = CardDefaults.cardColors(
                                        containerColor = DarkCard
                                    ),
                                    shape = MaterialTheme.shapes.medium,
                                    border = BorderStroke(0.5.dp, Border)
                                ) {
                                    Column(
                                        modifier = Modifier.padding(16.dp)
                                    ) {
                                        Text(
                                            text = "📊 RÉCAPITULATIF GLOBAL",
                                            style = MaterialTheme.typography.labelSmall,
                                            color = TextSecondary,
                                            fontWeight = FontWeight.Bold,
                                            modifier = Modifier.padding(bottom = 8.dp)
                                        )
                                        Row(
                                            modifier = Modifier.fillMaxWidth(),
                                            horizontalArrangement = Arrangement.SpaceBetween
                                        ) {
                                            FinanceStat(
                                                label = "Total scolarité",
                                                value = "$totalScolarite FCFA",
                                                color = BlueAccent
                                            )
                                        }
                                        Row(
                                            modifier = Modifier.fillMaxWidth(),
                                            horizontalArrangement = Arrangement.SpaceBetween
                                        ) {
                                            FinanceStat(
                                                label = "Total payé",
                                                value = "$totalPaye FCFA",
                                                color = Success
                                            )
                                        }
                                        Row(
                                            modifier = Modifier.fillMaxWidth(),
                                            horizontalArrangement = Arrangement.SpaceBetween
                                        ) {
                                            FinanceStat(
                                                label = "Reste à payer",
                                                value = "$totalReste FCFA",
                                                color = if (totalReste > 0) Error else Success
                                            )
                                        }
                                    }
                                }
                            }

                            // ✅ Détails par enfant AVEC PHOTO
                            items(data) { finance ->
                                Card(
                                    modifier = Modifier.fillMaxWidth(),
                                    colors = CardDefaults.cardColors(
                                        containerColor = DarkCard
                                    ),
                                    shape = MaterialTheme.shapes.medium,
                                    border = BorderStroke(0.5.dp, Border)
                                ) {
                                    Column(
                                        modifier = Modifier.padding(16.dp)
                                    ) {
                                        // ✅ En-tête enfant avec PHOTO
                                        Row(
                                            verticalAlignment = Alignment.CenterVertically,
                                            horizontalArrangement = Arrangement.spacedBy(12.dp)
                                        ) {
                                            // ✅ PHOTO DE L'ENFANT
                                            Box(
                                                modifier = Modifier
                                                    .size(48.dp)
                                                    .clip(CircleShape)
                                            ) {
                                                if (!finance.photoUrl.isNullOrEmpty()) {
                                                    Image(
                                                        painter = rememberAsyncImagePainter(
                                                            model = ImageRequest.Builder(context)
                                                                .data(finance.photoUrl)
                                                                .crossfade(true)
                                                                .build()
                                                        ),
                                                        contentDescription = "Photo de ${finance.eleveNom}",
                                                        modifier = Modifier.fillMaxSize(),
                                                        contentScale = ContentScale.Crop
                                                    )
                                                } else {
                                                    Icon(
                                                        imageVector = Icons.Default.Person,
                                                        contentDescription = "Photo par défaut",
                                                        modifier = Modifier.fillMaxSize(),
                                                        tint = TextSecondary
                                                    )
                                                }
                                            }

                                            Text(
                                                text = finance.eleveNom,
                                                style = MaterialTheme.typography.titleMedium,
                                                color = TextPrimary,
                                                fontWeight = FontWeight.SemiBold
                                            )
                                        }

                                        Spacer(modifier = Modifier.height(8.dp))

                                        // ✅ Stats financières
                                        Row(
                                            modifier = Modifier.fillMaxWidth(),
                                            horizontalArrangement = Arrangement.SpaceBetween
                                        ) {
                                            FinanceStat(
                                                label = "Frais",
                                                value = "${finance.fraisScolariteTotal} FCFA",
                                                color = BlueAccent
                                            )
                                            FinanceStat(
                                                label = "Payé",
                                                value = "${finance.totalPaye} FCFA",
                                                color = Success
                                            )
                                            FinanceStat(
                                                label = "Reste",
                                                value = "${finance.fraisScolariteTotal - finance.totalPaye} FCFA",
                                                color = if (finance.fraisScolariteTotal - finance.totalPaye > 0) Error else Success
                                            )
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
private fun FinanceStat(
    label: String,
    value: String,
    color: Color
) {
    Column {
        Text(
            text = value,
            style = MaterialTheme.typography.bodyMedium,
            color = color,
            fontWeight = FontWeight.SemiBold
        )
        Text(
            text = label,
            style = MaterialTheme.typography.labelSmall,
            color = TextSecondary
        )
    }
}