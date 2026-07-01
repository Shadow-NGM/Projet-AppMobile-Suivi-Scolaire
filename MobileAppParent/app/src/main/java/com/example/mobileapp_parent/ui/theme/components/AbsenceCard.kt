package com.example.mobileapp_parent.ui.theme.components

import androidx.compose.foundation.layout.*
import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import com.example.mobileapp_parent.data.model.Absences.Absence
import com.example.mobileapp_parent.data.model.Absences.getPeriodeLabel

@Composable
fun AbsenceCard(
    absence: Absence,
    modifier: Modifier = Modifier
) {
    Card(
        modifier = modifier.fillMaxWidth(),
        elevation = CardDefaults.cardElevation(defaultElevation = 1.dp)
    ) {
        Column(modifier = Modifier.padding(16.dp)) {
            // ✅ Première ligne : Date + Période
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween
            ) {
                Text(
                    text = "📅 ${absence.dateAbsence}",
                    style = MaterialTheme.typography.bodyLarge
                )

                // ✅ Affiche la période (Matin, Après-midi, Journée entière)
                Text(
                    text = absence.getPeriodeLabel(),
                    style = MaterialTheme.typography.bodyMedium,
                    color = MaterialTheme.colorScheme.onSurfaceVariant
                )
            }

            Spacer(modifier = Modifier.height(4.dp))

            // ✅ Deuxième ligne : Statut + Motif
            Row(
                modifier = Modifier.fillMaxWidth(),
                horizontalArrangement = Arrangement.SpaceBetween
            ) {
                val statusText = if (absence.justifie) "✅ Justifiée" else "❌ Non justifiée"
                val statusColor = if (absence.justifie) MaterialTheme.colorScheme.primary else MaterialTheme.colorScheme.error

                Text(
                    text = statusText,
                    color = statusColor,
                    style = MaterialTheme.typography.titleSmall
                )

                Text(
                    text = "📝 ${absence.motif ?: "Aucun motif fourni"}",
                    style = MaterialTheme.typography.bodyMedium,
                    color = MaterialTheme.colorScheme.onSurfaceVariant
                )
            }
        }
    }
}