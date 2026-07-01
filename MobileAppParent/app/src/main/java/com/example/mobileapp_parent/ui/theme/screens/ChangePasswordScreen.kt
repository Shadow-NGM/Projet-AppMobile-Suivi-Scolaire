package com.example.mobileapp_parent.ui.theme.screens

import android.widget.Toast
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.text.KeyboardOptions
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.Lock
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.input.KeyboardType
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.text.style.TextAlign
import androidx.compose.ui.unit.dp
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.navigation.NavHostController
import com.example.mobileapp_parent.ui.theme.components.TopBar
import com.example.mobileapp_parent.ui.theme.navigation.Screen
import com.example.mobileapp_parent.utils.Resource
import com.example.mobileapp_parent.utils.TokenManager
import com.example.mobileapp_parent.viewModel.ProfileViewModel

@Composable
fun ChangePasswordScreen(
    navController: NavHostController,
    viewModel: ProfileViewModel,
    isFirstLogin: Boolean = false
) {
    val context = LocalContext.current
    val changeState by viewModel.passwordChangeState.collectAsStateWithLifecycle()

    val currentPassword by viewModel.currentPasswordInput
    val newPassword by viewModel.newPasswordInput
    val confirmPassword by viewModel.confirmPasswordInput

    // Gestion du changement de mot de passe
    LaunchedEffect(changeState) {
        when (changeState) {
            is Resource.Success -> {
                TokenManager(context).savePasswordChanged(true)
                Toast.makeText(context, "Mot de passe configuré avec succès !", Toast.LENGTH_SHORT).show()
                navController.navigate(Screen.Dashboard.route) {
                    popUpTo(Screen.ChangePassword.route) { inclusive = true }
                }
            }
            is Resource.Error -> {
                Toast.makeText(context, (changeState as Resource.Error).message, Toast.LENGTH_LONG).show()
            }
            else -> {}
        }
    }

    Scaffold(
        topBar = {
            TopBar(
                title = if (isFirstLogin) "Sécurisez votre compte" else "Modifier mot de passe",
                onBackClick = if (!isFirstLogin) {
                    { navController.popBackStack() }
                } else null
            )
        }
    ) { paddingValues ->
        Box(
            modifier = Modifier
                .fillMaxSize()
                .padding(paddingValues),
            contentAlignment = Alignment.Center
        ) {
            Column(
                modifier = Modifier
                    .fillMaxWidth()
                    .padding(horizontal = 24.dp),
                horizontalAlignment = Alignment.CenterHorizontally,
                verticalArrangement = Arrangement.spacedBy(16.dp)
            ) {

                Text(
                    text = if (isFirstLogin) "Sécurisez votre compte" else "Modifier votre mot de passe",
                    style = MaterialTheme.typography.headlineMedium,
                    color = if (isFirstLogin) MaterialTheme.colorScheme.error else MaterialTheme.colorScheme.primary,
                    textAlign = TextAlign.Center
                )

                Text(
                    text = if (isFirstLogin) {
                        "Il s'agit de votre première connexion. Veuillez personnaliser votre mot de passe pour accéder aux données scolaires."
                    } else {
                        "Pour des raisons de sécurité, nous vous recommandons de changer régulièrement votre mot de passe."
                    },
                    style = MaterialTheme.typography.bodyMedium,
                    textAlign = TextAlign.Center,
                    color = MaterialTheme.colorScheme.onSurfaceVariant,
                    modifier = Modifier.padding(bottom = 8.dp)
                )

                //Mot de passe actuel
                OutlinedTextField(
                    value = currentPassword,
                    onValueChange = { viewModel.onCurrentPasswordChange(it) },
                    label = { Text("Mot de passe actuel") },
                    leadingIcon = { Icon(Icons.Default.Lock, contentDescription = null) },
                    visualTransformation = PasswordVisualTransformation(),
                    keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Password),
                    singleLine = true,
                    modifier = Modifier.fillMaxWidth()
                )

                // Nouveau mot de passe
                OutlinedTextField(
                    value = newPassword,
                    onValueChange = { viewModel.onNewPasswordChange(it) },
                    label = { Text("Nouveau mot de passe") },
                    leadingIcon = { Icon(Icons.Default.Lock, contentDescription = null) },
                    visualTransformation = PasswordVisualTransformation(),
                    keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Password),
                    singleLine = true,
                    modifier = Modifier.fillMaxWidth()
                )

                // Confirmation du mot de passe
                OutlinedTextField(
                    value = confirmPassword,
                    onValueChange = { viewModel.onConfirmPasswordChange(it) },
                    label = { Text("Confirmer le mot de passe") },
                    leadingIcon = { Icon(Icons.Default.Lock, contentDescription = null) },
                    visualTransformation = PasswordVisualTransformation(),
                    keyboardOptions = KeyboardOptions(keyboardType = KeyboardType.Password),
                    singleLine = true,
                    modifier = Modifier.fillMaxWidth()
                )

                Spacer(modifier = Modifier.height(12.dp))

                // Bouton Valider
                Button(
                    onClick = {
                        if (isFirstLogin) {
                            viewModel.updatePassword()
                        } else {
                            viewModel.updatePasswordWithCurrent()
                        }
                    },
                    colors = ButtonDefaults.buttonColors(
                        containerColor = if (isFirstLogin) MaterialTheme.colorScheme.error else MaterialTheme.colorScheme.primary
                    ),
                    modifier = Modifier
                        .fillMaxWidth()
                        .height(50.dp),
                    enabled = changeState !is Resource.Loading
                ) {
                    if (changeState is Resource.Loading) {
                        CircularProgressIndicator(
                            color = if (isFirstLogin) MaterialTheme.colorScheme.onError else MaterialTheme.colorScheme.onPrimary,
                            modifier = Modifier.size(24.dp),
                            strokeWidth = 2.dp
                        )
                    } else {
                        Text(
                            if (isFirstLogin) "Valider et continuer" else "Modifier",
                            style = MaterialTheme.typography.titleMedium
                        )
                    }
                }

                // Bouton Annuler (UNIQUEMENT si ce n'est pas la première connexion)
                if (!isFirstLogin) {
                    TextButton(
                        onClick = { navController.popBackStack() },
                        modifier = Modifier.fillMaxWidth()
                    ) {
                        Text("Annuler", style = MaterialTheme.typography.bodyLarge)
                    }
                }
            }
        }
    }
}