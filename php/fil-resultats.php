<?php
$filPage = [];
if ($origine === 'classification') {
    $filPage[] = ['libelle' => 'Groupes', 'href' => 'specialites-classification.php?vue=groupe'];
}
if ($origine !== 'accueil') {
    $filPage[] = ['libelle' => 'Critères', 'action' => 'questionnaire()'];
}
