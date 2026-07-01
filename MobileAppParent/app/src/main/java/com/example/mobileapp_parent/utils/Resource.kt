package com.example.mobileapp_parent.utils

sealed class Resource<out T> {
    /**
     * Représente l'état initial ou l'action de chargement en cours
     */
    object Loading : Resource<Nothing>()

    /**
     * Représente un succès réseau avec les données décodées
     */
    data class Success<out T>(val data: T) : Resource<T>()

    /**
     * Représente un échec (Erreur serveur, problème de validation, ou absence de connexion)
     */
    data class Error(val message: String) : Resource<Nothing>()
}