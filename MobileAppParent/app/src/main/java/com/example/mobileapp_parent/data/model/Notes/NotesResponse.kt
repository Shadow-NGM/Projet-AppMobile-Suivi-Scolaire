package com.example.mobileapp_parent.data.model.Notes

data class NotesResponse(
    val status: String,
    val data: Map<String, TrimestreGroup> // Clé String = numéro du trimestre ("1", "2", "3")
)