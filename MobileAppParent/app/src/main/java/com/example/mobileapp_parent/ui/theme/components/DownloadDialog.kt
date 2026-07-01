package com.example.mobileapp_parent.ui.theme.components

import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.ui.res.stringResource
import com.example.mobileapp_parent.R

@Composable
fun DownloadDialog(
    onOpen: () -> Unit,
    onDownload: () -> Unit,
    onDismiss: () -> Unit
) {
    AlertDialog(
        onDismissRequest = onDismiss,
        title = {
            Text(
                text = "📄 Reçu de paiement",
                style = MaterialTheme.typography.titleLarge
            )
        },
        text = {
            Text(
                text = "Que souhaitez-vous faire avec ce reçu ?",
                style = MaterialTheme.typography.bodyMedium
            )
        },
        confirmButton = {
            TextButton(onClick = onOpen) {
                Text("📖 Ouvrir", style = MaterialTheme.typography.labelLarge)
            }
        },
        dismissButton = {
            TextButton(onClick = onDownload) {
                Text("⬇️ Télécharger", style = MaterialTheme.typography.labelLarge)
            }
        },
        containerColor = MaterialTheme.colorScheme.surface,
        shape = MaterialTheme.shapes.medium
    )
}