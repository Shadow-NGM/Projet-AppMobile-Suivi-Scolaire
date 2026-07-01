package com.example.mobileapp_parent.ui.theme

import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.darkColorScheme
import androidx.compose.runtime.Composable
import androidx.compose.ui.graphics.Color

private val DarkColorScheme = darkColorScheme(
    // ===== PRIMAIRE =====
    primary            = BluePrimary,
    onPrimary          = TextPrimary,
    primaryContainer   = DarkCard,
    onPrimaryContainer = BlueAccent,

    // ===== SECONDAIRE =====
    secondary            = BlueAccent,
    onSecondary          = DarkBgPrimary,
    secondaryContainer   = DarkBgTertiary,
    onSecondaryContainer = TextPrimary,

    // ===== TERTIAIRE =====
    tertiary            = BlueLight,
    onTertiary          = TextPrimary,
    tertiaryContainer   = DarkCard,
    onTertiaryContainer = TextSecondary,

    // ===== FOND =====
    background   = DarkBgPrimary,
    onBackground = TextPrimary,
    surface      = DarkBgSecondary,
    onSurface    = TextPrimary,

    // ===== VARIANTES =====
    surfaceVariant   = DarkBgTertiary,
    onSurfaceVariant = TextSecondary,

    // ===== ERREUR =====
    error   = Error,
    onError = TextPrimary,

    // ===== OUTLINE =====
    outline        = Border,
    outlineVariant = Divider,

    // ===== INVERSE =====
    inverseSurface   = TextPrimary,
    inverseOnSurface = DarkBgPrimary,
    inversePrimary   = BluePrimary,

    // ===== SCRIM =====
    scrim = Color(0x80000000)
)

@Composable
fun MobileAppParentTheme(
    content: @Composable () -> Unit
) {
    MaterialTheme(
        colorScheme = DarkColorScheme,
        typography  = Typography,
        content     = content
    )
}