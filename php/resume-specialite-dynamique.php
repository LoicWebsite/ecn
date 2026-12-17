<?php
/**
 * Résumé dynamique d'une spécialité.
 * Les attributs stables viennent de Specialite ; les données annuelles viennent de Rang.
 */

$dbResume = isset($db) ? $db : openDatabase();
$codeResume = isset($CodeSpecialite) ? $CodeSpecialite : '';
if ($codeResume === '' && isset($code) && $code !== 'inconnu') {
    $codeResume = $code;
}
if ($codeResume === '' && isset($specialite) && strlen($specialite) === 3) {
    $codeResume = $specialite;
}

$specialiteResume = null;
$rangParAnnee = [];
$libelleSpecialite = '';

$specialiteStmt = $dbResume->prepare(
    'SELECT CodeSpecialite, Specialite, Benefice, Type, Nature, Lieu, DureeInternat
     FROM Specialite WHERE CodeSpecialite = :code'
);
$specialiteStmt->execute([':code' => $codeResume]);
$specialiteResume = $specialiteStmt->fetch(PDO::FETCH_ASSOC);

if ($specialiteResume) {
    $rangStmt = $dbResume->prepare(
        'SELECT Annee, CHU, Poste, CESP, Dernier, DernierCESP
         FROM Rang WHERE CodeSpecialite = :code
         ORDER BY Annee DESC, Dernier DESC, DernierCESP DESC, CHU'
    );
    $rangStmt->execute([':code' => $codeResume]);

    while ($rangRow = $rangStmt->fetch(PDO::FETCH_ASSOC)) {
        $annee = intval($rangRow['Annee']);
        if (!isset($rangParAnnee[$annee])) {
            $rangParAnnee[$annee] = [
                'poste' => 0,
                'cesp' => 0,
                'posteDisponible' => false,
                'cespDisponible' => false,
                'dernier' => 0,
                'chuDernier' => '',
                'dernierCesp' => 0,
                'chuDernierCesp' => '',
            ];
        }

        $rangParAnnee[$annee]['poste'] += intval($rangRow['Poste']);
        $rangParAnnee[$annee]['cesp'] += intval($rangRow['CESP']);
        $rangParAnnee[$annee]['posteDisponible'] = $rangParAnnee[$annee]['posteDisponible'] || $rangRow['Poste'] !== null;
        $rangParAnnee[$annee]['cespDisponible'] = $rangParAnnee[$annee]['cespDisponible'] || $rangRow['CESP'] !== null;

        if (intval($rangRow['Dernier']) > $rangParAnnee[$annee]['dernier']) {
            $rangParAnnee[$annee]['dernier'] = intval($rangRow['Dernier']);
            $rangParAnnee[$annee]['chuDernier'] = $rangRow['CHU'];
        }
        if (intval($rangRow['DernierCESP']) > $rangParAnnee[$annee]['dernierCesp']) {
            $rangParAnnee[$annee]['dernierCesp'] = intval($rangRow['DernierCESP']);
            $rangParAnnee[$annee]['chuDernierCesp'] = $rangRow['CHU'];
        }
    }
}

if ($specialiteResume) {
    $montantResume = new NumberFormatter('fr-FR', NumberFormatter::DECIMAL);
    $libelleSpecialiteResume = $specialiteResume['Specialite'];
    $libelleSpecialite = $libelleSpecialiteResume;
    $typeSpecialiteResume = getLibelleTypeNature($specialiteResume['Type'], $specialiteResume['Nature']);
    $lieuSpecialiteResume = getLibelleLieu($specialiteResume['Lieu']);

    echo "<div id='resume' class='container resume-specialite'>";
    if (!empty($presentationDetailQuestionnaire)) {
        echo "<div class='volet-specialite'>";
        echo "<button class='btn btn-light btn-block text-left d-flex justify-content-between align-items-center' type='button' data-toggle='collapse' data-target='#detail' aria-expanded='false' aria-controls='detail'>";
        echo "<span><i class='bi bi-info-circle' aria-hidden='true'></i> &nbsp;Détail de la spécialité</span><i class='bi bi-chevron-down' aria-hidden='true'></i></button>";
    } else {
        echo "<h1 class='h4' style='margin-top:20px;'>CHU pour la spécialité : " . escapeHtml($libelleSpecialiteResume) . "</h1>";
        echo "<p id='resume-title' class='h5 resume-title'>";
        echo "<a class='h5' data-toggle='collapse' aria-expanded='false' aria-controls='detail' href='#detail'>";
        echo "<i id='symbole' class='bi bi-plus-circle-fill'></i>&nbsp; Détail de la spécialité";
        echo "</a></p>";
    }

    echo "<div id='detail' class='collapse'>";
    if (!empty($presentationDetailQuestionnaire)) {
        echo "<div class='p-3 border-top'>";
    }
    if (!empty($presentationDetailQuestionnaire)) {
        echo "<h3 class='h6'>Identité et exercice</h3>";
    } else {
        echo "<details class='resume-section' open><summary>Identité et exercice</summary>";
    }
    echo "<div class='resume-identity-grid'>";
    echo "<div class='resume-label'>Spécialité</div><div>" . escapeHtml($libelleSpecialiteResume) . "</div>";
    echo "<div class='resume-label'>Code</div><div><strong>" . escapeHtml($specialiteResume['CodeSpecialite']) . "</strong></div>";
    echo "<div class='resume-label'>Type</div><div>" . escapeHtml($typeSpecialiteResume) . "</div>";
    echo "<div class='resume-label'>Durée</div><div>" . intval($specialiteResume['DureeInternat']) . " ans</div>";
    echo "<div class='resume-label'>Lieu</div><div>" . escapeHtml($lieuSpecialiteResume) . "</div>";
    $revenuResume = $specialiteResume['Benefice'] === null
        ? 'Non disponible'
        : $montantResume->format(intval($specialiteResume['Benefice'])) . ' €';
    echo "<div class='resume-label'>Revenu net</div><div>" . $revenuResume . "</div>";
    echo "</div>";
    if (empty($presentationDetailQuestionnaire)) {
        echo "</details>";
    }

    if (!empty($presentationDetailQuestionnaire)) {
        echo "<h3 class='h6 mt-3'>Rangs et postes par année</h3>";
        if (empty($rangParAnnee)) {
            echo "<p>Aucune donnée annuelle disponible pour cette spécialité.</p>";
        } else {
            echo "<table class='resume-chronologie'>";
            echo "<caption class='sr-only'>Postes et rangs du dernier admis par année</caption>";
            echo "<thead><tr><th scope='col'>Année</th><th scope='col'>Postes hors CESP</th><th scope='col'>Postes CESP</th><th scope='col'>Rang dernier et CHU</th><th scope='col'>Rang dernier CESP et CHU</th></tr></thead>";
            $periodePrecedente = null;
            foreach ($rangParAnnee as $anneeResume => $valeurs) {
                $periode = $anneeResume >= ANNEE_PREMIER_EDN ? 'EDN' : 'ECN';
                if ($periode !== $periodePrecedente) {
                    if ($periodePrecedente !== null) {
                        echo "</tbody>";
                    }
                    $libellePeriode = $periode === 'EDN' ? 'EDN — rang par groupe de spécialités' : 'ECN — rang national';
                    echo "<tbody><tr class='resume-periode'><th scope='rowgroup' colspan='5'>" . $libellePeriode . "</th></tr>";
                    $periodePrecedente = $periode;
                }
                $postes = $valeurs['posteDisponible'] ? $montantResume->format($valeurs['poste']) : '—';
                $cespResume = $valeurs['cespDisponible'] ? $montantResume->format($valeurs['cesp']) : '—';
                $rangPrincipal = $valeurs['dernier'] > 0 ? $montantResume->format($valeurs['dernier']) : '—';
                $rangCesp = $valeurs['dernierCesp'] > 0 ? $montantResume->format($valeurs['dernierCesp']) : '—';
                echo "<tr class='resume-annee'><th scope='row'>" . $anneeResume . "</th>";
                echo "<td data-label='Postes hors CESP'>" . $postes . "</td>";
                echo "<td data-label='Postes CESP'>" . $cespResume . "</td>";
                echo "<td data-label='Rang dernier'>" . $rangPrincipal;
                if ($valeurs['dernier'] > 0 && $valeurs['chuDernier'] !== '') {
                    echo "<span class='resume-chronologie-chu'>" . escapeHtml($valeurs['chuDernier']) . "</span>";
                }
                echo "</td><td data-label='Rang dernier CESP'>" . $rangCesp;
                if ($valeurs['dernierCesp'] > 0 && $valeurs['chuDernierCesp'] !== '') {
                    echo "<span class='resume-chronologie-chu'>" . escapeHtml($valeurs['chuDernierCesp']) . "</span>";
                }
                echo "</td></tr>";
            }
            echo "</tbody></table>";
            echo "<p class='small text-muted mt-2 mb-0'>Les rangs ECN et EDN ne sont pas directement comparables. — : donnée indisponible.</p>";
        }
    } else {
        echo "<details class='resume-section' open><summary>Rangs et postes récents</summary>";
        echo "<div class='resume-rang-table'>";
        echo "<div class='resume-rang-grid resume-grid-head'><div>Année</div><div>Postes</div><div>CESP</div><div>Dernier</div><div>CHU</div><div>Dernier CESP</div><div>CHU</div></div>";
        foreach ([2025, 2024] as $anneeResume) {
            $valeurs = $rangParAnnee[$anneeResume] ?? ['poste' => 0, 'cesp' => 0, 'dernier' => 0, 'chuDernier' => '', 'dernierCesp' => 0, 'chuDernierCesp' => ''];
            $rangPrincipal = $valeurs['dernier'] > 0 ? $montantResume->format($valeurs['dernier']) : '-';
            $rangCesp = $valeurs['dernierCesp'] > 0 ? $montantResume->format($valeurs['dernierCesp']) : '-';
            echo "<div class='resume-rang-grid resume-grid-row'><div data-label='Année'><strong>" . $anneeResume . "</strong></div><div data-label='Postes'>" . $montantResume->format($valeurs['poste']) . "</div><div data-label='CESP'>" . $montantResume->format($valeurs['cesp']) . "</div><div class='resume-rang-value' data-label='Dernier'>" . $rangPrincipal . "</div><div class='resume-rang-chu' data-label='CHU'>" . escapeHtml($valeurs['chuDernier']) . "</div><div class='resume-rang-value' data-label='Dernier CESP'>" . $rangCesp . "</div><div class='resume-rang-chu' data-label='CHU CESP'>" . escapeHtml($valeurs['chuDernierCesp']) . "</div></div>";
        }
        echo "</div></details>";

        echo "<details class='resume-section'><summary>Historique des rangs principaux</summary>";
        echo "<div class='resume-history'>";
        foreach ($rangParAnnee as $anneeResume => $valeurs) {
            if ($anneeResume >= 2024) {
                continue;
            }
            $dernier = $valeurs['dernier'] > 0 ? $montantResume->format($valeurs['dernier']) : '-';
            echo "<div><strong>" . $anneeResume . "</strong><span class='resume-rang-value'>" . $dernier . "</span><span class='resume-rang-chu'>" . escapeHtml($valeurs['chuDernier']) . "</span></div>";
        }
        echo "</div></details>";
    }
    if (!empty($presentationDetailQuestionnaire)) {
        echo "</div>";
    }
    echo "</div>";
    if (!empty($presentationDetailQuestionnaire)) {
        echo "</div>";
    }
    echo "</div>";

    echo "<script>
        (function () {
            var toggle = document.querySelector('#resume-title > a');
            var icon = document.querySelector('#resume-title #symbole');
            if (!toggle || !icon || !window.MutationObserver) return;
            new MutationObserver(function () {
                var ouvert = toggle.getAttribute('aria-expanded') === 'true';
                icon.classList.toggle('bi-plus-circle-fill', !ouvert);
                icon.classList.toggle('bi-dash-circle-fill', ouvert);
            }).observe(toggle, { attributes: true, attributeFilter: ['aria-expanded'] });
        }());
    </script>";
}
?>
