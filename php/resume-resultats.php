<?php
$resultatSingulier = $natureResultats === 'chu' ? 'CHU' : 'spécialité';
$resultatPluriel = $natureResultats === 'chu' ? 'CHU' : 'spécialités';
$singulier = $nombreResultats == 1;
echo "<h2 class='h5 text-center mb-1'>" . $nombreResultats . " " . ($singulier ? $resultatSingulier . " correspond" : $resultatPluriel . " correspondent") . " à vos critères</h2>";

$contexteResultats = [];
if (is_numeric($rang) && $rang > 0) {
    $contexteResultats[] = "Rang : " . getLibelleRang($rang);
}
$contexteResultats[] = "Année de référence : " . escapeHtml($reference);
if ($groupe !== 'groupeIndifferent') {
    $contexteResultats[] = "Groupe : " . escapeHtml(getLibelleGroupe($groupe));
}
if ($cesp === 'on') {
    $contexteResultats[] = "CESP uniquement";
}
echo "<p class='text-muted text-center'>" . implode(" &middot; ", $contexteResultats) . "</p>";
if ($cesp === 'on' && is_numeric($rang) && $rang > 0 && !empty($rangCespUtiliseEnRemplacement)) {
    echo "<p class='small text-muted'>Lorsque le rang CESP est indisponible, le rang général est utilisé comme repère pour filtrer les résultats. Ce n'est pas un rang CESP.</p>";
}
