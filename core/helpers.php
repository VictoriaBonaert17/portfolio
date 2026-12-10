<?php
// Échappe tout texte affiché (protection XSS)
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}

// Découpe un texte en lignes non vides
function lignes(string $texte): array
{
    return array_values(array_filter(array_map('trim', explode("\n", $texte))));
}
