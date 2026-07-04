package com.example.mobileapp_parent.ui.theme.screens

import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.Image
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.CircleShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.KeyboardArrowRight
import androidx.compose.material.icons.filled.Notifications
import androidx.compose.material.icons.filled.Person
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.draw.clip
import androidx.compose.ui.layout.ContentScale
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import coil.compose.rememberAsyncImagePainter
import coil.request.ImageRequest
import com.example.mobileapp_parent.ui.theme.components.BottomNavigationBar
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.ui.theme.navigation.Screen
import com.example.mobileapp_parent.ui.theme.*
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.utils.TokenManager
import com.example.mobileapp_parent.viewModel.DashboardViewModel
import com.example.mobileapp_parent.viewModel.NotificationViewModel
import com.example.mobileapp_parent.viewModel.ProfileViewModel

@Composable
fun DashboardScreen(
    navController: NavHostController,
    viewModel: DashboardViewModel,
    profileViewModel: ProfileViewModel,
    notificationViewModel: NotificationViewModel
) {
    val context = LocalContext.current
    val enfantsState by viewModel.enfantsState.collectAsStateWithLifecycle()
    val logoutState by profileViewModel.logoutState.collectAsStateWithLifecycle()
    val parentInfo by profileViewModel.parentInfo.collectAsStateWithLifecycle()
    val nonLues by notificationViewModel.nonLues.collectAsStateWithLifecycle()
    // chargement au démarrage
    LaunchedEffect(Unit) {
        viewModel.fetchEnfants()
        notificationViewModel.fetchNotifications()
    }

    LaunchedEffect(logoutState) {
        if (logoutState is Resource.Success) {
            navController.navigate(Screen.Login.route) {
                popUpTo(0) { inclusive = true }
            }
        }
    }

    LaunchedEffect(enfantsState) {
        if (enfantsState is Resource.Error) {
            val message = (enfantsState as Resource.Error).message
            if (message.contains("expirée") || message.contains("non authentifié")) {
                TokenManager(context).clearAll()
                navController.navigate(Screen.Login.route) {
                    popUpTo(0) { inclusive = true }
                }
            }
        }
    }

    Scaffold(
        topBar = {
            TopBar(
                title = "Espace Parent",
                actions = {
                    BadgedBox(
                        badge = {
                            if (nonLues > 0) {
                                Badge(
                                    containerColor = Error,
                                    modifier = Modifier
                                ) {
                                    Text(
                                        text = nonLues.toString(),
                                        color = TextPrimary,
                                        fontSize = 10.sp
                                    )
                                }
                            }
                        }
                    ) {
                        IconButton(onClick = {
                            navController.navigate(Screen.Annonces.route){
                                // On nettoie la pile pour éviter de bloquer le retour
                                popUpTo(Screen.Dashboard.route) {
                                    inclusive = false  // On garde le Dashboard dans la pile
                                }
                                launchSingleTop = true
                            }
                        }) {
                            Icon(
                                Icons.Default.Notifications,
                                contentDescription = "Annonces",
                                tint = TextPrimary
                            )
                        }
                    }
                }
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
                .background(DarkBgPrimary)
        ) {
            when (enfantsState) {
                null, is Resource.Loading -> {
                    CircularProgressIndicator(
                        modifier = Modifier.align(Alignment.Center),
                        color = BlueAccent
                    )
                }
                is Resource.Error -> {
                    Text(
                        text = (enfantsState as Resource.Error).message,
                        color = Error,
                        modifier = Modifier.align(Alignment.Center).padding(16.dp)
                    )
                }
                is Resource.Success -> {
                    val enfants = (enfantsState as Resource.Success).data.data

                    LazyColumn(
                        modifier = Modifier.fillMaxSize(),
                        contentPadding = PaddingValues(16.dp),
                        verticalArrangement = Arrangement.spacedBy(16.dp)
                    ) {
                        // Message d'accueil
                        item {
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
                                        text = "👋 Bonjour cher Parent",
                                        style = MaterialTheme.typography.labelSmall,
                                        color = TextSecondary,
                                        fontWeight = FontWeight.Bold
                                    )

                                    Text(
                                        text = "Bienvenue sur votre espace de suivi scolaire",
                                        style = MaterialTheme.typography.bodySmall,
                                        color = TextSecondary
                                    )
                                }
                            }
                        }

                        // section du titre
                        item {
                            Text(
                                text = "VOS ENFANTS INSCRITS",
                                style = MaterialTheme.typography.labelSmall,
                                color = TextSecondary,
                                fontWeight = FontWeight.Bold,
                                letterSpacing = 1.5.sp
                            )
                        }

                        if (enfants.isEmpty()) {
                            item {
                                Text(
                                    text = "Aucun enfant rattaché à ce compte.",
                                    color = TextSecondary,
                                    modifier = Modifier.padding(16.dp)
                                )
                            }
                        } else {
                            items(enfants) { enfant ->
                                Card(
                                    modifier = Modifier
                                        .fillMaxWidth()
                                        .clickable {
                                            navController.navigate(Screen.DetailsEnfant.createRoute(enfant.id))
                                        },
                                    colors = CardDefaults.cardColors(
                                        containerColor = DarkCard
                                    ),
                                    shape = MaterialTheme.shapes.medium,
                                    border = BorderStroke(0.5.dp, Border)
                                ) {
                                    Row(
                                        modifier = Modifier
                                            .fillMaxWidth()
                                            .padding(16.dp),
                                        verticalAlignment = Alignment.CenterVertically,
                                        horizontalArrangement = Arrangement.spacedBy(12.dp)
                                    ) {
                                        Box(
                                            modifier = Modifier
                                                .size(48.dp)
                                                .clip(CircleShape)
                                        ) {
                                            if (!enfant.photoUrl.isNullOrEmpty()) {
                                                Image(
                                                    painter = rememberAsyncImagePainter(
                                                        model = ImageRequest.Builder(context)
                                                            .data(enfant.photoUrl)
                                                            .crossfade(true)
                                                            .build()
                                                    ),
                                                    contentDescription = "Photo de ${enfant.prenom}",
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

                                        // Les informations de l'enfant
                                        Column(
                                            modifier = Modifier.weight(1f)
                                        ) {
                                            Text(
                                                text = "${enfant.prenom} ${enfant.nom.uppercase()}",
                                                style = MaterialTheme.typography.titleMedium,
                                                color = TextPrimary
                                            )
                                            Text(
                                                text = "Classe : ${enfant.classe?.nom ?: "Non définie"}",
                                                style = MaterialTheme.typography.bodyMedium,
                                                color = TextSecondary
                                            )
                                            val statutLabel = when (enfant.statutScolaire) {
                                                "actif" -> "Actif"
                                                "exclu" -> "Exclu"
                                                "transfere" -> "Transféré"
                                                else -> "N/A"
                                            }
                                            val statutColor = when (enfant.statutScolaire) {
                                                "actif" -> Success
                                                "exclu" -> Error
                                                "transfere" -> Warning
                                                else -> TextSecondary
                                            }
                                            Text(
                                                text = statutLabel,
                                                style = MaterialTheme.typography.bodySmall,
                                                color = statutColor
                                            )
                                        }

                                        Icon(
                                            imageVector = Icons.Default.KeyboardArrowRight,
                                            contentDescription = null,
                                            tint = TextSecondary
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