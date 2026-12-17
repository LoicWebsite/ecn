<?php
$filPage = [];
if ($origine === 'classification') {
    $filPage[] = ['libelle' => 'Groupes', 'href' => 'specialites-classification.php?vue=groupe'];
}
if ($depuis === 'statistiques') {
    $filPage[] = ['libelle' => 'Statistiques'];
    $filPage[] = ['libelle' => 'Évolution des postes', 'action' => 'statistiques()'];
} else {
    if ($origine !== 'accueil') {
        $filPage[] = ['libelle' => 'Critères', 'action' => 'questionnaire()'];
    }
    if ($depuis === 'comparer') {
        $filPage[] = ['libelle' => 'Comparaison', 'action' => 'comparer()'];
    } elseif ($depuis === 'tableau') {
        $filPage[] = ['libelle' => 'Résultats : spécialités', 'action' => 'tableau()'];
    } else {
        $filPage[] = ['libelle' => 'Résultats : spécialités', 'action' => 'liste()'];
    }
}
$titrePage = 'CHU pour la spécialité : ' . getLibelleSpecialite($code);
$etapePage = getLibelleSpecialite($code);
