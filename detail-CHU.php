<?php
	require_once "php/controleParametre.php";
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?php echo $chu !== '' ? escapeHtml("Spécialités et postes d'internat accessibles à " . $chu . " aux EDN selon votre rang, avec le rang du dernier admis pour chaque spécialité.") : "Spécialités et postes d'internat accessibles dans un CHU aux EDN selon votre rang, avec le rang du dernier admis pour chaque spécialité."; ?>">

	<?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";
	
        // Google Analytics
		include "php/GoogleAnalytics.php";
	?>
    
	<title><?php echo $chu !== '' ? escapeHtml("Spécialités à " . $chu . " : postes et rangs limites | EDN") : "Spécialités par CHU : postes et rangs limites | EDN"; ?></title>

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
	</style>

  </head>
  <body id="hautdepage" data-spy="scroll" data-target="#navigation" data-offset="0">

	<?php
		include "php/menu-questionnaire.php";
		require_once "php/controleParametre.php";
		require_once "php/fonctionECN.php";
	
		// ouverture de la base de données
		$db = openDatabase();
	?>
	
	<?php
		include "php/fil-resultats.php";
		$filPage[] = ['libelle' => 'Résultats : CHU', 'action' => 'liste()'];
		$titrePage = $chu !== '' ? 'Spécialités à ' . $chu : 'Spécialités par CHU';
		$etapePage = $chu !== '' ? $chu : 'Détail du CHU';
		include "php/entete-page.php";
	?>
		
	<!-- affichage du détail d'un CHU -->		
	<div id="CHU" class="container">
		<?php ob_start(); ?>
		<div class="volet-criteres">
			<button class="btn btn-light btn-block text-left d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#critere" aria-expanded="false" aria-controls="critere"><span>Vos critères de choix</span></button>
		
	<?php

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

		// requête pour compter le nombres de postes et de CESP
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
			" . $whereSpecialite . " AND rangPoste.CHU=:chu;";
		if ($debug) echo "SQL POSTE = " . $sql ."<br/>";
		try {
			$rangCespUtiliseEnRemplacement = hasRangCespRemplacement($db, $cesp, $rang, $anneePoste, $anneeReference, $where . " AND rangPoste.CHU = :chu", [':chu' => $chu]);
			$stmt = $db->prepare($sql);
			$stmt->execute([':anneePoste' => $anneePoste, ':anneeReference' => $anneeReference, ':chu' => $chu]);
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
		$sql = "SELECT rangPoste.CodeSpecialite AS CodeSpecialite,
					COALESCE(rangDernier.Dernier, 0) AS DernierRef,
					COALESCE(rangDernier.DernierCESP, 0) AS DernierCESPRef,
					COALESCE(rangPoste.Poste, 0) AS PosteRef,
					COALESCE(rangPoste.CESP, 0) AS CESPRef
				FROM Rang rangPoste
				INNER JOIN Specialite ON Specialite.CodeSpecialite = rangPoste.CodeSpecialite
				LEFT JOIN Rang rangDernier
					ON rangDernier.CodeSpecialite = rangPoste.CodeSpecialite
					AND rangDernier.CHU = rangPoste.CHU
					AND rangDernier.Annee = :anneeReference
				WHERE rangPoste.Annee = :anneePoste
					AND rangPoste.CHU = :chu
					" . preg_replace('/^ WHERE /', ' AND ', $whereSpecialite) . ";";
		if ($debug) echo "SQL = " . $sql ."<br/>";

		// exécution de la requête
		try {
			$stmt = $db->prepare($sql);
			$stmt->execute([':anneePoste' => $anneePoste, ':anneeReference' => $anneeReference, ':chu' => $chu]);
			$result = $stmt;

			$nombreResultats = $result->rowCount();
			$natureResultats = 'specialite';
			include "php/resume-resultats.php";
			echo $commandesResultats;
			$commandesResultats = '';
			if ($rangCespDisponible) {
				$paramsModeRang = ['code' => $code, 'chu' => $chu, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine, 'depuis' => $depuis];
				echo renderRangModeSelector($paramsModeRang, $rangMode['mode']);
			}

			// liste
			echo "<table class='table-hover' style='width:100%;'>";
			echo "<thead class='text-center'>";
			echo "<tr><th colspan=2 style='width:50%'>" . $result->rowCount() ." Spécialités à " . $chu . "</th>";
			$libelle = $anneePoste;
			echo "<th style='width:20%;'> ".$montant->format($nbPoste)." postes " . $libelle . "<br/><i class='bi bi-info-circle-fill' data-toggle='tooltip' data-html='true' title='Le nombre de postes est issu de l&apos;arrêté publié par le Journal Officiel. Ce nombre de postes exclut les CESP. <br/>L&apos;année correspond à l&apos;année de publication au Journal Officiel.'></i></th>";
				$infoTooltipRang = "À partir de 2024, il s&apos;agit du rang limite par groupe de spécialités.<br>Auparavant c&apos;était le rang limite national par spécialité.";
				if ($rangCespDisponible) {
					$infoTooltipRang .= "<br/>" . getRangModeTooltipDescription();
				}
				$libelleEnteteRang = $afficherDernierCesp ? "Rang dernier CESP " : "Rang dernier ";
				echo "<th style='width:20%'>" . $libelleEnteteRang . $anneeReference . "<br/><i class='bi bi-info-circle-fill' data-toggle='tooltip' data-html='true' title='" . $infoTooltipRang . "'></i></th>";
			echo "<th style='width:10%;'> ".$montant->format($nbCESP)." CESP " . $libelle . " <br/><i class='bi bi-info-circle-fill' data-toggle='tooltip' data-html='true' title='Le nombre de postes réservés aux CESP est issu de l&apos;arrêté publié par le Journal Officiel.<br/>Une cellule vide signifie qu&apos;il n&apos;y a pas de poste CESP pour cette spécialité.'></i></th>";
			echo "</tr></thead>";
			echo "<tbody>";

			// récupération des données à afficher
			while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
				extract($row);
				echo "<tr>";
				echo "<td class='acronyme'>" . $CodeSpecialite . "</td>";
				$mentionCesp = (intval($PosteRef) === 0 && intval($CESPRef) > 0) ? " <small class='text-muted'>(CESP uniquement)</small>" : "";
				echo "<td>" . getLibelleSpecialite($CodeSpecialite) . $mentionCesp . "</td>";
				$dernierPrincipal = intval($DernierRef);
				$dernierCesp = intval($DernierCESPRef);
				$dernierValeurAffichee = $afficherDernierCesp ? $dernierCesp : $dernierPrincipal;
				$dernier = $dernierValeurAffichee > 0 ? $montant->format($dernierValeurAffichee) : "-";
				$tooltipRangs = " data-toggle='tooltip' data-html='true' title='Dernier " . escapeHtml($anneeReference) . " : " . escapeHtml($dernierPrincipal > 0 ? $montant->format($dernierPrincipal) : "0") . "<br/>Dernier CESP " . escapeHtml($anneeReference) . " : " . escapeHtml($dernierCesp > 0 ? $montant->format($dernierCesp) : "0") . "'";
				$libellePoste = $PosteRef;
				$libelleCesp = $CESPRef;
				$poste = $montant->format($libellePoste);
				echo "<td class='text-center'>" . $poste . "</td>";
				echo "<td class='text-center'" . $tooltipRangs . ">" . $dernier . "</td>";
				if ($libelleCesp <> 0) {
					$nbCesp = $montant->format($libelleCesp);
				} else {
					$nbCesp = '';
				}
				echo "<td class='derniereColonne text-center'>" . $nbCesp . "</td>";
				echo "<td class='milieu'></td>";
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
		<p class=text-center>
			<button class='btn btn-primary btn-retour' onclick='liste()'>&larr;&nbsp; Retour aux résultats : CHU</button>
		</p>
		<?php if ($origine !== 'accueil') { ?>
		<p class=text-center>
			<button class='btn btn-primary btn-retour' onclick='questionnaire()'>&larr;&nbsp; Retour aux critères</button>
		</p>
		<?php } ?>
		<?php include "php/retour-classification.php"; ?>
		<p class="text-center"><a class="retour-accueil" href="choix-specialite-chu-celine-ecn.php">&larr; Retour à l'accueil</a></p>
	</footer>
	<?php
		// jQuery et Bootstrap sont nécessaires au menu hamburger, aux tooltips et aux accordéons.
		include "php/librairie.php";
	?>

	<script>
		$(function () {
			$('[data-toggle="tooltip"]').tooltip()
		})
	</script>
	
	<!-- navigation -->
	<script>

		// pour aller au détail format carte
		function carte() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('carte-chu.php', array_merge(['page' => 'poste', 'code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine, 'depuis' => $depuis], getRangModeQueryParam($rangMode['mode']))) ) . ";";
			?>
		}

		// pour retourner à la liste des résultats
		function liste() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('liste-CHU.php', array_merge(['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine], getRangModeQueryParam($rangMode['mode']))) ) . ";";
			?>
		}

		// pour retourner au questionnaire
		function questionnaire() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('questionnaire-choix-specialite.php', ['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine])) . ";";
			?>
		}
		
	</script>


  </body>
</html>