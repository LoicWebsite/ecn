<!doctype html>

	<?php

	// récupération-contrôle des paramètres
		include "php/controleParametre.php";
	
	?>

<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Liste des CHU et villes où vous pouvez candidater aux EDN selon votre rang, avec le nombre de postes et de spécialités accessibles dans chacun.">

	<?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";
	
        // Google Analytics
		include "php/GoogleAnalytics.php";
	?>

    <title>Liste des CHU accessibles selon votre rang | EDN</title>

	<?php
		// styles nécessaires à l'application (bootstrap + fontawasome + ECN)
		include "php/style.php";

		// Balise canonique pour éviter les doublons dus aux paramètres d'URL
		include "php/canonical.php";
	?>
	
	<style>
		th {
			position:sticky;
			top: 50px;
			text-align:center;
			z-index:1;
		}
		td {
			border-left-style:dotted;
			border-right-style:dotted;
			cursor: default;
		}
		.critere {
			color:navy;
		}
	</style>

  </head>
  <body id="hautdepage">

	<?php
		include "php/menu-questionnaire.php";
	?>

	<?php
		include "php/fil-resultats.php";
		$titrePage = "Résultats : CHU";
		include "php/entete-page.php";
	?>

	<div id="reponse" class="container">
		<?php ob_start(); ?>
		<p>
			<button class="btn btn-secondary btn-sm" disabled title="Affichage des CHU en liste">en liste &nbsp; <i class="bi bi-list-ul" aria-hidden="true"></i></button>
			&nbsp; <button class="btn btn-primary btn-sm" onclick="carte()" title="Affichage des CHU sur une carte de France">en carte &nbsp; <i class="bi bi-geo-alt-fill" aria-hidden="true"></i></button>
		</p>
		<div class="volet-criteres">
			<button class="btn btn-light btn-block text-left d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#critere" aria-expanded="false" aria-controls="critere"><span>Vos critères de choix</span></button>
		
	<?php

		// fonctions communes
		require_once "php/fonctionECN.php";
			
		// ouverture de la base de données
		$db = openDatabase();
		
		// affichage des critères
		echo "<div id='critere' class='collapse'>";
		echo "<div class='row'>";
		echo "<div class='col-md-5 offset-md-1'>";
		echo "<ul>";
		echo "<li>rang visé ou obtenu = <span class='critere'>" . getLibelleRang($rang) . "</span></li>";
		echo "<li>année de référence = <span class='critere'>" . getLibelleReference($reference) . "</span></li>";
		echo "<li>type de spécialité = <span class='critere'>" . getLibelleType($type) . "</span></li>";
		echo "<li>CESP uniquement = <span class='critere'>" . getLibelleCESP($cesp) . "</span></li>";
		echo "</ul>";
		echo "</div>";
		echo "<div class='col-md-5'>"; 
		echo "<ul>";
		echo "<li>durée de l'internat = <span class='critere'>" . getLibelleInternat($internat). "</span></li>";
		echo "<li>lieu d'exercice = <span class='critere'>" . getLibelleLieu($lieu) . "</span></li>";
		echo "<li>bénéfice net en libéral = <span class='critere'>" . getLibelleBenefice($benefice) . "</span></li>";
		echo "<li>groupe de spécialités = <span class='critere'>" . getLibelleGroupe($groupe) . "</span></li>";
		echo "</ul>";
		echo "</div>";
		echo "</div>";
		echo "</div>\n";
		echo "</div>\n";
		$commandesResultats = ob_get_clean();

		// préparation de la clause where pour sélectionner les spécialités en fonction des critères
		$rangMode = getRangDisplayMode($db, $reference);
		$anneeReference = $rangMode['year'];
		$anneePoste = getRangDisplayPosteYear($db, $reference);
		$rangCespDisponible = $rangMode['available'];
		$afficherDernierCesp = ($rangMode['mode'] === 'cesp');
		$rangFilterExpression = getRangFilterExpression($cesp);
		$where = " WHERE Specialite.Type <> '' AND " . getPostesDisponiblesCondition($cesp, $rang);

		if (($type <> "") and ($type <> "typeIndifferent")) {
			if ($type == "medico-chirurgical") {
				$where = $where . " AND Type = 'mixte'";
			} elseif ($type == "organe") {
				$where = $where . " AND Nature = 'organe'";
			} elseif ($type == "transversal") {
				$where = $where . " AND Nature = 'transversale'";
			} elseif ($type == "chirurgie") {
				$where = $where . " AND Type = 'chirurgie'";
			}
		}

		if ($cesp == "on") {
			$where = $where . " AND COALESCE(rangPoste.CESP, 0) <> 0";
		}

		if (($lieu <> "") and ($lieu <> "lieuIndifferent")) {
//			$where = $where . " AND Lieu = '" . utf8_decode($lieu) . "'";
			$where = $where . " AND Lieu = '" . $lieu . "'";
		}

		if (($internat <> "") and ($internat <> "internatIndifferent") and ($internat > 0)) {
			$where = $where . " AND DureeInternat = $internat";
		}

		if ($groupe <> "groupeIndifferent") {
			$where = $where . " AND Groupe = '" . $groupe . "'";
		}

		if (($benefice <> "") and ($benefice <> "beneficeIndifferent")) {
			if ($benefice == "benefice60") {$where = $where . " AND Benefice <= 60000";}
			elseif ($benefice == "benefice100") {$where = $where . " AND Benefice >= 60000 AND Benefice <= 100000";}
			elseif ($benefice == "benefice140") {$where = $where . " AND Benefice >= 100000 AND Benefice <= 140000";}
			elseif ($benefice == "benefice500") {$where = $where . " AND Benefice >= 140000";}
		}

		if (($rang <> "") and ($rang > 0) and ($rang <> "rangIndifferent")) {
			$whereSpecialite = $where . " AND COALESCE(" . $rangFilterExpression . ", 0) >= '" . $rang ."'";
		} else {
			$whereSpecialite = $where;
		}

		// Agrégation par CHU : rangPoste et rangDernier sont reliés par
		// CodeSpecialite et CHU pour éviter de multiplier les lignes.
		$nbPoste = 0;
		$nbCESP = 0;
		$rangCespUtiliseEnRemplacement = false;
		$sql = "SELECT rangPoste.CHU,
				SUM(COALESCE(rangPoste.Poste, 0)) AS totalPoste,
				SUM(COALESCE(rangPoste.CESP, 0)) AS totalCESP
			FROM Specialite
			INNER JOIN Rang rangPoste
				ON Specialite.CodeSpecialite = rangPoste.CodeSpecialite
				AND rangPoste.Annee = :anneePoste
			LEFT JOIN Rang rangDernier
				ON Specialite.CodeSpecialite = rangDernier.CodeSpecialite
				AND rangDernier.CHU = rangPoste.CHU
				AND rangDernier.Annee = :anneeReference
			" . $whereSpecialite . " GROUP BY rangPoste.CHU;";
		if ($debug) echo "SQL POSTE = " . $sql ."<br/>";
		try {
			$rangCespUtiliseEnRemplacement = hasRangCespRemplacement($db, $cesp, $rang, $anneePoste, $anneeReference, $where);
			$stmt = $db->prepare($sql);
			$stmt->execute([':anneePoste' => $anneePoste, ':anneeReference' => $anneeReference]);
			$result = $stmt;
			while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
				extract($row);
				$nbPoste += $totalPoste;
				$nbCESP += $totalCESP;
			}
		}
		catch(PDOException $erreur)	{
			echo "Erreur SELECT Nb Postes : " . $erreur->getMessage();
		}

		// préparation de la requête pour recherche les CHU correspondant aux spécialités
		$montant = new NumberFormatter("fr-FR", NumberFormatter::DECIMAL);
		$sql = "SELECT rangPoste.CHU,
					MAX(COALESCE(rangDernier.Dernier, 0)) AS DernierRef,
					MAX(COALESCE(rangDernier.DernierCESP, 0)) AS DernierCESPRef,
					SUM(COALESCE(rangPoste.Poste, 0)) AS PosteRef,
					SUM(COALESCE(rangPoste.CESP, 0)) AS CESPRef
				FROM Rang rangPoste
				INNER JOIN Specialite ON Specialite.CodeSpecialite = rangPoste.CodeSpecialite
				LEFT JOIN Rang rangDernier
					ON rangDernier.CodeSpecialite = rangPoste.CodeSpecialite
					AND rangDernier.CHU = rangPoste.CHU
					AND rangDernier.Annee = :anneeReference
				WHERE rangPoste.Annee = :anneePoste
					" . preg_replace('/^ WHERE /', ' AND ', $whereSpecialite) . "
				GROUP BY rangPoste.CHU;";
		if ($debug) echo "SQL = " . $sql ."<br/>";

		// exécution de la requête
		try {
			$stmt = $db->prepare($sql);
			$stmt->execute([':anneePoste' => $anneePoste, ':anneeReference' => $anneeReference]);
			$result = $stmt;

			$nombreResultats = $result->rowCount();
			$natureResultats = 'chu';
			include "php/resume-resultats.php";
			echo $commandesResultats;
			$commandesResultats = '';
			if ($rangCespDisponible) {
				$paramsModeRang = ['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine, 'depuis' => $depuis];
				echo renderRangModeSelector($paramsModeRang, $rangMode['mode']);
			}

			$variationsPostes = getVariationPostes($db, $anneePoste, 'CHU', $where);

			// liste
			echo "<table class='table-hover' style='width:100%;'>";
			echo "<caption style='caption-side:top;'>Sélectionnez <i class='bi bi-cursor-fill' aria-hidden='true'></i> un CHU pour voir ses spécialités.</caption>";
			echo "<thead class='text-center'>";
			echo "<tr><th style='width:50%'>" . $result->rowCount() ." CHU<br/><i class='bi bi-info-circle-fill' data-toggle='tooltip' data-html='true' title='Sélectionnez un CHU pour voir ses spécialités.'></i></th>";
			$libelleReference = $anneePoste;
			echo "<th style='width:20%;'> ".$montant->format($nbPoste)." postes " . $libelleReference . "<br/><i class='bi bi-info-circle-fill' data-toggle='tooltip' data-html='true' title='Le nombre de postes est issu de l&apos;arrêté publié par le Journal Officiel. Ce nombre de postes exclut les CESP.'></i></th>";
			$infoTooltipRang = "À partir de 2024, il s&apos;agit du rang limite par groupe de spécialités.<br>Auparavant c&apos;était le rang limite national par spécialité.";
			if ($rangCespDisponible) {
				$infoTooltipRang .= "<br/>" . getRangModeTooltipDescription();
			}
			$libelleEnteteRang = $afficherDernierCesp ? "Rang dernier CESP " : "Rang dernier ";
			echo "<th style='width:20%'>" . $libelleEnteteRang . $anneeReference . "<br/><i class='bi bi-info-circle-fill' data-toggle='tooltip' data-html='true' title='" . $infoTooltipRang . "'></i></th>";
			echo "<th style='width:10%;'> ".$montant->format($nbCESP)." CESP " . $libelleReference . " <br/><i class='bi bi-info-circle-fill' data-toggle='tooltip' data-html='true' title='Le nombre de postes réservés aux CESP est issu de l&apos;arrêté publié par le Journal Officiel.<br/>Une cellule vide signifie qu&apos;il n&apos;y a pas de poste CESP pour cette spécialité.'></i></th>";
			echo "</tr></thead>";
			echo "<tbody>";

			// récupération des données à afficher
			while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
				extract($row);
				echo "<tr onclick='zoom(" . json_encode($CHU) . ")'>";
				echo "<td class='text-center'>" . escapeHtml($CHU) . "</td>";
				$dernierAffiche = $afficherDernierCesp ? $DernierCESPRef : $DernierRef;
				$dernier = intval($dernierAffiche) > 0 ? $montant->format($dernierAffiche) : "-";
				$tooltipRangs = " data-toggle='tooltip' data-html='true' title='Dernier " . escapeHtml($anneeReference) . " : " . escapeHtml(intval($DernierRef) > 0 ? $montant->format($DernierRef) : "0") . "<br/>Dernier CESP " . escapeHtml($anneeReference) . " : " . escapeHtml(intval($DernierCESPRef) > 0 ? $montant->format($DernierCESPRef) : "0") . "'";
				$poste = $PosteRef;
				$libelleCesp = $CESPRef;
				$poste = $montant->format($poste);
				echo "<td class='text-center' style='position:relative; padding-right:4.5em;'>" . $poste . renderVariationPostes($variationsPostes[$CHU] ?? null, $anneePoste) . "</td>";
				echo "<td class='text-center'" . $tooltipRangs . ">" . $dernier . "</td>";
				if ($libelleCesp <> 0) {
					$nbCesp = $montant->format($libelleCesp);
				} else {
					$nbCesp = '';
				}
				echo "<td class='derniereColonne text-center'>" . $nbCesp . "</td>";
				echo "</tr>";
			}
			echo "<tr><td colspan=5 style='border-top-style:solid; border-left-style:hidden; border-right-style:hidden; border-bottom-style:hidden;'></td></tr>";
			echo "</tbody>";
			echo "</table>";
		}
		catch(PDOException $erreur)	{
			echo $commandesResultats;
			echo "Erreur SELECT Specialite : " . $erreur->getMessage();
		}

	?>
	</div>

	<!-- retour en arrière vers le formulaire -->
	<footer style='margin-top:40px; margin-bottom:80px;'>
		<br/>
		<?php if ($origine !== 'accueil') { ?>
		<p class="text-center"><button class="btn btn-primary btn-retour" onclick="questionnaire()">&larr; Retour aux critères</button></p>
		<?php } ?>
		<?php include "php/retour-classification.php"; ?>
		<p class="text-center"><a class="retour-accueil" href="choix-specialite-chu-celine-ecn.php">&larr; Retour à l'accueil</a></p>
	</footer>

	<?php
		// librairies javascript nécessaires à l'application (jquery + popper + bootstrap)
		include "php/librairie.php";
	?>
	
	<!-- activation tooltip -->
	<script>
		$(function () {
			$('[data-toggle="tooltip"]').tooltip()
		})
	</script>
	
	<!-- navigation -->
	<script>
		//pour basculer sur l'affichage en tableau
		function tableau() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('tableau-specialite.php', array_merge(['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine, 'depuis' => 'tableau'], getRangModeQueryParam($rangMode['mode']))) ) . ";";
			?>
		}

		// pour retourner en arrière dans l'historique du navigateur
		function questionnaire() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('questionnaire-choix-specialite.php', ['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine])) . ";";
			?>
		}

		// pour afficher les CHU sur une carte de France
		function carte() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('carte-chu-liste.php', array_merge(['rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine], getRangModeQueryParam($rangMode['mode']))) ) . ";";
			?>
		}

		// pour zoomer sur une spécialité
		function zoom(chu) {
			<?php
				$baseDetailChu = buildSafeUrl('detail-CHU.php', array_merge(['rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine, 'depuis' => 'liste'], getRangModeQueryParam($rangMode['mode'])));
				echo "window.location.href=" . json_encode($baseDetailChu) . " + '&chu=' + encodeURIComponent(chu);";
			?>
		}
	</script>
	
  </body>
</html>