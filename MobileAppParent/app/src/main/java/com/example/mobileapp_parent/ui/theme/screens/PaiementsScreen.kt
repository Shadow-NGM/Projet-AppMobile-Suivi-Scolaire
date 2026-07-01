package com.example.mobileapp_parent.ui.theme.screens

import android.content.ContentValues
import android.content.Context
import android.os.Build
import android.os.Environment
import android.provider.MediaStore
import android.widget.Toast
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import com.example.mobileapp_parent.ui.theme.components.BottomNavigationBar
import com.example.mobileapp_parent.ui.theme.components.PaiementCard
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.viewModel.PaiementsViewModel
import okhttp3.ResponseBody
import java.io.File
import java.io.FileOutputStream

@Composable
fun PaiementsScreen(
    navController: NavHostController,
    viewModel: PaiementsViewModel,
    eleveId: Int
) {
    val context = LocalContext.current
    val paiementsState by viewModel.paiementsState.collectAsStateWithLifecycle()
    val downloadState by viewModel.downloadState.collectAsStateWithLifecycle()

    LaunchedEffect(eleveId) {
        viewModel.fetchPaiements(eleveId)
    }

    // ✅ Téléchargement automatique sans dialogue
    LaunchedEffect(downloadState) {
        when (downloadState) {
            is Resource.Success -> {
                val responseBody = (downloadState as Resource.Success).data
                savePdfToDownloads(context, responseBody)
                viewModel.resetDownloadState()
            }
            is Resource.Error -> {
                Toast.makeText(
                    context,
                    (downloadState as Resource.Error).message,
                    Toast.LENGTH_LONG
                ).show()
                viewModel.resetDownloadState()
            }
            else -> {}
        }
    }

    Scaffold(
        topBar = {
            TopBar(
                title = "Situation Financière",
                onBackClick = { navController.popBackStack() }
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
            when (paiementsState) {
                null, is Resource.Loading -> {
                    CircularProgressIndicator(modifier = Modifier.align(Alignment.Center))
                }
                is Resource.Error -> {
                    Text(
                        text = (paiementsState as Resource.Error).message,
                        color = MaterialTheme.colorScheme.error,
                        modifier = Modifier.align(Alignment.Center)
                    )
                }
                is Resource.Success -> {
                    val finance = (paiementsState as Resource.Success).data.data

                    Column(modifier = Modifier.fillMaxSize()) {
                        // ✅ Carte récapitulative
                        Card(
                            modifier = Modifier
                                .fillMaxWidth()
                                .padding(16.dp),
                            colors = CardDefaults.cardColors(
                                containerColor = MaterialTheme.colorScheme.surfaceVariant
                            )
                        ) {
                            Column(
                                modifier = Modifier.padding(16.dp),
                                verticalArrangement = Arrangement.spacedBy(4.dp)
                            ) {
                                Row(
                                    modifier = Modifier.fillMaxWidth(),
                                    horizontalArrangement = Arrangement.SpaceBetween
                                ) {
                                    Text("Scolarité totale :")
                                    Text("${finance.fraisScolariteTotal} FCFA", style = MaterialTheme.typography.bodyLarge)
                                }
                                Row(
                                    modifier = Modifier.fillMaxWidth(),
                                    horizontalArrangement = Arrangement.SpaceBetween
                                ) {
                                    Text("Total réglé :")
                                    Text("${finance.totalPaye} FCFA", color = MaterialTheme.colorScheme.primary, style = MaterialTheme.typography.bodyLarge)
                                }
                                HorizontalDivider(modifier = Modifier.padding(vertical = 4.dp))
                                Row(
                                    modifier = Modifier.fillMaxWidth(),
                                    horizontalArrangement = Arrangement.SpaceBetween
                                ) {
                                    Text("Reste à recouvrer :", style = MaterialTheme.typography.titleMedium)
                                    Text("${finance.resteAPayer} FCFA", color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.titleMedium)
                                }
                            }
                        }

                        Text(
                            "Historique des versements",
                            style = MaterialTheme.typography.titleMedium,
                            modifier = Modifier.padding(horizontal = 16.dp, vertical = 4.dp)
                        )

                        if (finance.historiqueVersements.isEmpty()) {
                            Text("Aucun versement enregistré.", modifier = Modifier.padding(16.dp))
                        } else {
                            LazyColumn(
                                modifier = Modifier.fillMaxSize(),
                                contentPadding = PaddingValues(16.dp),
                                verticalArrangement = Arrangement.spacedBy(8.dp)
                            ) {
                                items(finance.historiqueVersements) { paiement ->
                                    PaiementCard(
                                        paiement = paiement,
                                        onDownloadClick = {
                                            viewModel.downloadRecu(paiement.id)
                                        }
                                    )
                                }
                            }
                        }
                    }
                }
            }

            if (downloadState is Resource.Loading) {
                LinearProgressIndicator(modifier = Modifier.fillMaxWidth().align(Alignment.TopCenter))
            }
        }
    }
}

// ===== FONCTION DE TÉLÉCHARGEMENT =====

/**
 * Sauvegarde le PDF dans le dossier Téléchargements
 */
private fun savePdfToDownloads(context: Context, responseBody: ResponseBody) {
    try {
        val fileName = "recu_paiement_${System.currentTimeMillis()}.pdf"

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
            // ✅ Android 10+
            val resolver = context.contentResolver
            val contentValues = ContentValues().apply {
                put(MediaStore.MediaColumns.DISPLAY_NAME, fileName)
                put(MediaStore.MediaColumns.MIME_TYPE, "application/pdf")
                put(MediaStore.MediaColumns.RELATIVE_PATH, Environment.DIRECTORY_DOWNLOADS)
            }
            val uri = resolver.insert(MediaStore.Downloads.EXTERNAL_CONTENT_URI, contentValues)
            uri?.let {
                resolver.openOutputStream(it)?.use { outputStream ->
                    responseBody.byteStream().use { inputStream ->
                        inputStream.copyTo(outputStream)
                    }
                }
                Toast.makeText(
                    context,
                    "✅ PDF téléchargé : $fileName",
                    Toast.LENGTH_LONG
                ).show()
            }
        } else {
            // ✅ Android 9 et moins
            val downloadsDir = Environment.getExternalStoragePublicDirectory(Environment.DIRECTORY_DOWNLOADS)
            val file = File(downloadsDir, fileName)
            FileOutputStream(file).use { output ->
                responseBody.byteStream().use { input ->
                    input.copyTo(output)
                }
            }
            Toast.makeText(
                context,
                "✅ PDF téléchargé : $fileName",
                Toast.LENGTH_LONG
            ).show()
        }

    } catch (e: Exception) {
        e.printStackTrace()
        Toast.makeText(context, "Erreur: ${e.message}", Toast.LENGTH_SHORT).show()
    }
}