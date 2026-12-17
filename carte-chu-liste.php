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
    <meta name="description" content="Visualisez sur une carte de France les CHU où candidater selon votre rang, votre année de référence et vos critères de choix d'internat aux EDN.">

	<?php
		include "php/favicon.php";
		include "php/GoogleAnalytics.php";
	?>

    <title>Carte de France des CHU selon vos critères | EDN</title>

	<?php
		include "php/style.php";
		include "php/canonical.php";
	?>

	<style>
		.carte {
			width: 100%;
			margin: 0 auto;
			padding: 0;
		}
		path {
			stroke: gray;
			stroke-width: 1px;
			stroke-linecap: round;
			stroke-linejoin: round;
			stroke-opacity: .25;
			fill: lightblue;
		}
		g a:hover {
		  text-decoration: none;
		  cursor: pointer;
		}
		g:hover path {
			fill: #86cce0;
		}
		text {
			font-size: 18px;
    	}
    	@media (max-width: 576px) {
      		text {
        		font-size: 22px;
      		}
    	}
    	.accessible {
    		fill: blue;
    	}
    	text {
    		fill: gray;
    	}
	.critere { color:navy; }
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
			<button class="btn btn-primary btn-sm" onclick="liste()" title="Affichage des CHU en liste">en liste &nbsp; <i class="bi bi-list-ul" aria-hidden="true"></i></button>
			&nbsp; <button class="btn btn-secondary btn-sm" title="Affichage des CHU sur une carte de France" disabled>en carte &nbsp; <i class="bi bi-geo-alt-fill" aria-hidden="true"></i></button>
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


		$listeCHU = array();
		$listePoste = array();
		$listeCesp = array();
		$listeDernier = array();
		$rangCespUtiliseEnRemplacement = false;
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
		try {
			$rangCespUtiliseEnRemplacement = hasRangCespRemplacement($db, $cesp, $rang, $anneePoste, $anneeReference, $where);
			$stmt = $db->prepare($sql);
			$stmt->execute([':anneePoste' => $anneePoste, ':anneeReference' => $anneeReference]);
			while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
				$listeCHU[] = $row['CHU'];
				$listePoste[] = $row['PosteRef'];
				$listeCesp[] = $row['CESPRef'];
				$listeDernier[] = $afficherDernierCesp ? $row['DernierCESPRef'] : $row['DernierRef'];
			}
			$nombreResultats = count($listeCHU);
			$natureResultats = 'chu';
			include "php/resume-resultats.php";
			echo $commandesResultats;
			$commandesResultats = '';
			echo "<p style='margin-bottom:0'>En <span style='color:blue;'>bleu</span> les CHU qui correspondent à vos critères. Toucher un CHU pour voir ses spécialités.</p>";
		}
		catch(PDOException $erreur)	{
			echo $commandesResultats;
			echo "Erreur SELECT CHU : " . $erreur->getMessage();
		}

		$db = null;
	?>
	</div>

	<!-- carte -->
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-2 col-md-1 col-sm-1">
			</div>
			<div class="carte col-lg-8 col-md-10 col-sm-10">
				<?php
					require_once "php/fonctionCarte.php";
					$page = "liste";
					include "php/carte-france-svg.php";
				?>
			</div>
			<div class="col-lg-2 col-md-1 col-sm-1">
			</div>
		</div>
	</div>

	<footer style='margin-top:40px; margin-bottom:80px;'>
		<br/>
		<?php if ($origine !== 'accueil') { ?>
		<p class="text-center"><button class="btn btn-primary btn-retour" onclick="questionnaire()">&larr; Retour aux critères</button></p>
		<?php } ?>
		<?php include "php/retour-classification.php"; ?>
		<p class="text-center"><a class="retour-accueil" href="choix-specialite-chu-celine-ecn.php">&larr; Retour à l'accueil</a></p>
	</footer>

	<?php
		include "php/librairie.php";
	?>

	<script>
		$(function () {
			$('g a').tooltip();
			$(document).on('click', 'g a[data-chu]', function () { zoom($(this).data('chu')); });
		});

		// pour revenir à l'affichage en liste
		function liste() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('liste-CHU.php', array_merge(['rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine], getRangModeQueryParam($rangMode['mode']))) ) . ";";
			?>
		}

		function questionnaire() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('questionnaire-choix-specialite.php', ['rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine])) . ";";
			?>
		}

		// pour voir les spécialités d'un CHU
		function zoom(chu) {
			<?php
				$baseDetailChu = buildSafeUrl('detail-CHU.php', array_merge(['rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine, 'depuis' => 'liste'], getRangModeQueryParam($rangMode['mode'])));
				echo "window.location.href=" . json_encode($baseDetailChu) . " + '&chu=' + encodeURIComponent(chu);";
			?>
		}
	</script>

  </body>
</html>
