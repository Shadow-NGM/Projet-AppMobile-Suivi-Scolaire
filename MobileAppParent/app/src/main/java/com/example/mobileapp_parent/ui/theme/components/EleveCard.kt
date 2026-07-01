package com.example.mobileapp_parent.ui.theme.components

import androidx.compose.foundation.Image
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Person
import androidx.compose.material3.*
import androidx.compose.runtime.Composable
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.style.TextOverflow
import androidx.compose.ui.unit.dp
import coil.compose.rememberAsyncImagePainter
import coil.request.ImageRequest
import com.example.mobileapp_parent.data.model.Parent.Eleve

@Composable
fun EleveCard(
    eleve: Eleve,
    onClick: () -> Unit,
    modifier: Modifier = Modifier
) {
    val context = LocalContext.current

    // ✅ Traduction du statut scolaire
    val statutLabel = when (eleve.statutScolaire) {
        "actif"     -> "Actif"
        "exclu"     -> "Exclu"
        "transfere" -> "Transféré"
        else        -> "N/A"
    }

    // ✅ Couleur selon statut
    val statutColor = when (eleve.statutScolaire) {
        "actif"     -> MaterialTheme.colorScheme.primary
        "exclu"     -> MaterialTheme.colorScheme.error
        "transfere" -> MaterialTheme.colorScheme.tertiary
        else        -> MaterialTheme.colorScheme.onSurfaceVariant
    }

    Card(
        modifier = modifier
            .fillMaxWidth()
            .clickable { onClick() },
        elevation = CardDefaults.cardElevation(defaultElevation = 2.dp)
    ) {
        Row(
            modifier = Modifier
                .fillMaxWidth()
                .padding(16.dp),
            verticalAlignment = Alignment.CenterVertically,
            horizontalArrangement = Arrangement.spacedBy(12.dp)
        ) {
            // ✅ PHOTO DE L'ÉLÈVE
            Box(
                modifier = Modifier
                    .size(60.dp)
                    .clip(MaterialTheme.shapes.medium)
            ) {
                if (!eleve.photoUrl.isNullOrEmpty()) {
                    Image(
                        painter = rememberAsyncImagePainter(
                            model = ImageRequest.Builder(context)
                                .data(eleve.photoUrl)
                                .crossfade(true)
                                .build()
                        ),
                        contentDescription = "Photo de ${eleve.prenom}",
                        modifier = Modifier.fillMaxSize(),
                        contentScale = ContentScale.Crop
                    )
                } else {
                    // ✅ Image par défaut si pas de photo
                    Icon(
                        imageVector = Icons.Default.Person,
                        contentDescription = "Photo par défaut",
                        modifier = Modifier.fillMaxSize(),
                        tint = MaterialTheme.colorScheme.onSurfaceVariant
                    )
                }
            }

            // ✅ INFOS DE L'ÉLÈVE
            Column(
                modifier = Modifier.weight(1f)
            ) {
                Text(
                    text = "${eleve.prenom} ${eleve.nom.uppercase()}",
                    style = MaterialTheme.typography.titleMedium,
                    maxLines = 1,
                    overflow = TextOverflow.Ellipsis
                )
                Text(
                    text = "Classe : ${eleve.classe?.nom ?: "Non définie"}",
                    style = MaterialTheme.typography.bodyMedium,
                    color = MaterialTheme.colorScheme.onSurfaceVariant
                )
                Text(
                    text = "Statut : $statutLabel",
                    style = MaterialTheme.typography.bodySmall,
                    color = statutColor
                )
            }
        }
    }
}