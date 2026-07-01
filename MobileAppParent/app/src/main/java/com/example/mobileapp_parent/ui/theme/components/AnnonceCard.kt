package com.example.mobileapp_parent.ui.theme.components

import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import com.example.mobileapp_parent.data.model.Annonces.Annonce

@Composable
fun AnnonceCard(
    annonce: Annonce,
    onMarkAsReadClick: () -> Unit,
    modifier: Modifier = Modifier
) {
    Card(
        modifier = modifier.fillMaxWidth(),
        colors = CardDefaults.cardColors(
            containerColor = if (annonce.lu) MaterialTheme.colorScheme.surface else MaterialTheme.colorScheme.secondaryContainer
        ),
        elevation = CardDefaults.cardElevation(defaultElevation = 2.dp)
    ) {
        Column(modifier = Modifier.padding(16.dp)) {
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween
            ) {
                Text(
                    text = annonce.titre,
                    style = MaterialTheme.typography.titleMedium,
                    modifier = Modifier.weight(1f)
                )
                if (!annonce.lu) {
                    Text(
                        text = "Nouvelle",
                        color = MaterialTheme.colorScheme.error,
                        style = MaterialTheme.typography.labelSmall,
                        modifier = Modifier.padding(start = 4.dp)
                    )
                }
            }
            Text(
                text = "Publiée le : ${annonce.datePublication}",
                style = MaterialTheme.typography.bodySmall,
                color = MaterialTheme.colorScheme.onSurfaceVariant
            )
            Spacer(modifier = Modifier.height(8.dp))
            Text(text = annonce.message, style = MaterialTheme.typography.bodyMedium)

            if (!annonce.lu) {
                Spacer(modifier = Modifier.height(8.dp))
                TextButton(
                    onClick = onMarkAsReadClick,
                    modifier = Modifier.align(Alignment.End)
                ) {
                    Text("Marquer comme lue")
                }
            }
        }
    }
}