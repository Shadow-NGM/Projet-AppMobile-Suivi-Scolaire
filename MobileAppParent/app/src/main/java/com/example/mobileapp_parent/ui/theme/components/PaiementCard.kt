package com.example.mobileapp_parent.ui.theme.components

import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import com.example.mobileapp_parent.data.model.Paiements.Paiement
import java.text.NumberFormat
import java.util.Locale

@Composable
fun PaiementCard(
    paiement: Paiement,
    onDownloadClick: () -> Unit,
    modifier: Modifier = Modifier
) {
    // Formatage du montant : 15000 --> "15 000"
    val montantFormate = NumberFormat.getNumberInstance(Locale.FRANCE)
        .format(paiement.montant.toLong())

    Card(
        modifier = modifier.fillMaxWidth(),
        elevation = CardDefaults.cardElevation(defaultElevation = 1.dp)
    ) {
        Row(
            modifier = Modifier
                .padding(16.dp)
                .fillMaxWidth(),
            horizontalArrangement = Arrangement.SpaceBetween,
            verticalAlignment = Alignment.CenterVertically
        ) {
            Column(modifier = Modifier.weight(1f)) {
                Text(
                    text = "Réf : ${paiement.reference}",
                    style = MaterialTheme.typography.bodyMedium
                )
                Text(
                    text = "Le : ${paiement.datePaiement}",
                    style = MaterialTheme.typography.bodySmall,
                    color = MaterialTheme.colorScheme.onSurfaceVariant
                )
                Spacer(modifier = Modifier.height(2.dp))
                Text(
                    text = "$montantFormate FCFA",
                    style = MaterialTheme.typography.titleMedium,
                    color = MaterialTheme.colorScheme.primary
                )
            }
            Button(onClick = onDownloadClick) {
                Text("Reçu PDF", style = MaterialTheme.typography.labelMedium)
            }
        }
    }
}