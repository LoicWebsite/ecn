<?php
	require_once "php/controleParametre.php";
	require_once "php/fonctionECN.php";
	$libelleSeo = getLibelleSpecialite($code);
	$specialiteConnue = ($libelleSeo !== 'spécialité inconnue');
?>
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?php echo $specialiteConnue ? escapeHtml("Carte de France des CHU proposant la spécialité " . $libelleSeo . " aux EDN, avec les postes et les rangs limites par CHU.") : "Carte de France des CHU proposant une spécialité médicale ou chirurgicale aux EDN, avec les postes et les rangs limites par CHU."; ?>">

	<?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";
	
		// Google Analytics
		include "php/GoogleAnalytics.php";
	?>

    <title><?php echo $specialiteConnue ? escapeHtml("Carte des CHU pour la spécialité " . $libelleSeo . " | EDN") : "Carte de France des CHU par spécialité | EDN"; ?></title>
    
	<?php
		// styles nécessaires à l'application (bootstrap + fontawasome + ECN)
		include "php/style.php";

		// Balise canonique pour éviter les doublons dus aux paramètres d'URL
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
	</style>

  </head>
  <body id="hautdepage" class="presentation-detail">

	<?php
		// menu de l'application, contrôle des paramètres et fonctions communes
		include "php/menu-questionnaire.php";
		require_once "php/controleParametre.php";
		require_once "php/fonctionECN.php";
		include "php/fonctionCarte.php";
	
		// ouverture de la base de données
		$db = openDatabase();
		$rangYearColumns = getRangYearColumns($db);
		$rangMode = getRangDisplayMode($db, $reference, null, $rangYearColumns);
		$anneeRang = getRangDisplayYear($db, $reference);
		$rangSources = resolveAnnualRangSources($rangYearColumns, intval($reference));
		$anneePoste = $rangSources['poste']['year'] ?? intval($reference);
		$anneeCesp = $rangSources['cesp']['year'] ?? intval($reference);
	?>

	<?php
		include "php/fil-specialite.php";
		include "php/entete-page.php";
		$CodeSpecialite = $code;
	?>

	<!-- titre -->	
	<div id='titre' class='container'>

	<?php

		$listeCHU = array();
		$listeDernier = array();
		$listeDernierPrincipal = array();
		$listeDernierCESP = array();
		$listeRangCompare = array();
		$listePoste = array();
		$listeCesp = array();

		// exécution de la requête
		try {
			$rangRows = getRangRowsWide($db, $CodeSpecialite);
			$montant = new NumberFormatter("fr-FR", NumberFormatter::DECIMAL);
			$nbCHU = 0;
			$rangCespUtiliseEnRemplacement = false;
			$i = 0;
			
			// récupération des rangs à mémoriser dans un tableau
			foreach ($rangRows as $row) {
				extract($row);
				$anneeReference = $rangSources['dernier']['year'] ?? intval($reference);
				$dernierPrincipal = $row['Dernier' . $anneeReference] ?? 0;
				$dernierCesp = $row['DernierCESP' . $anneeReference] ?? 0;
				$dernier = $dernierPrincipal;
				$poste = $row['Poste' . $anneePoste] ?? 0;
				$libelleCesp = $row['CESP' . $anneeCesp] ?? 0;

				$listeCHU[] = $CHU;
				$listeDernier[] = $dernier;
				$listeDernierPrincipal[] = $dernierPrincipal;
				$listeDernierCESP[] = $dernierCesp;
				$listeRangCompare[] = getRangComparaison($dernierPrincipal, $dernierCesp, $cesp);
				$listePoste[] = $poste;
				$listeCesp[] = $libelleCesp;
	
				// Comptage des CHU correspondant aux critères et aux postes disponibles.
				if ($cesp == "on") {
					if (($libelleCesp != null) and ($libelleCesp > 0 )) {
						$cespOk = true;
					} else {
						$cespOk = false;
					}
				} else {
					$cespOk = true;
				}

				if (($rang != "rangIndifferent") and ($rang != null) and ($rang != 0)) {
					if ($listeRangCompare[$i] >= $rang) {
						$rangOk = true;
					} else {
						$rangOk = false;
					}
				} else {
					$rangOk = true;
				}

				if ($cespOk && postesDisponibles($poste, $libelleCesp, $cesp, $rang) && intval($dernierCesp) === 0 && intval($dernierPrincipal) > 0) {
					$rangCespUtiliseEnRemplacement = true;
				}
				if (($rangOk) and ($cespOk) and postesDisponibles($poste, $libelleCesp, $cesp, $rang)) {
					$nbCHU += 1;
				}

				$i += 1;
			}
			
			// titre de la page
			$nombreChu = $nbCHU;
			include "php/resume-resultats-chu.php";
			echo "<p><button class='btn btn-primary btn-sm' onclick='detail()' title='Affichage des CHU en liste'>en liste &nbsp; <i class='bi bi-list-ul' aria-hidden='true'></i></button>";
			echo " &nbsp; <button class='btn btn-secondary btn-sm' disabled title='Affichage des CHU sur une carte de France'>en carte &nbsp; <i class='bi bi-geo-alt-fill' aria-hidden='true'></i></button></p>";
			$presentationDetailQuestionnaire = true;
			include "php/resume-specialite-dynamique.php";
			include "php/evolution-specialite.php";
 			echo "<p style='margin-bottom:0'>En <span style='color:blue;'>bleu</span> les CHU accessibles avec vos critères. Certains postes sont réservés aux CESP.</p>";

			if ($debug) {
				var_dump($listeCHU);
				var_dump($listePoste);
				var_dump($listeCesp);
				var_dump($listeDernier);
			}
		}
		catch(PDOException $erreur)	{
			echo "Erreur : " . $erreur->getMessage();
		}

		// fermeture de la base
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
					$page = "poste";
					include "php/carte-france-svg.php";
				?>
			</div>
			<div class="col-lg-2 col-md-1 col-sm-1">
			</div>
		</div>
	</div>
 	<div>
 		<br/>
 		<p class="text-center">Cliquer &nbsp;<i class='bi bi-cursor-fill'></i>&nbsp; sur un CHU pour voir le détail.<br/>
		</p>
	</div>
	
	<!-- retour en arrière vers le formulaire -->
	<footer style='margin-top:40px; margin-bottom:80px;'>
		<br/>
		<?php
			if ($depuis == "statistiques") {
				echo "<p class='text-center'><button class='btn btn-primary btn-retour' onclick='statistiques()'>&larr;&nbsp; Retour à l&apos;évolution des postes</button></p>";
			} else {
		?>
		<p class=text-center>
		<?php
			if ($depuis == "comparer") {
				echo "<button class='btn btn-primary btn-retour' onclick='comparer()'>&larr;&nbsp; Retour à la comparaison</button>";
			} elseif ($depuis == "tableau") {
				echo "<button class='btn btn-primary btn-retour' onclick='tableau()'>&larr;&nbsp; Retour aux résultats : spécialités</button>";
			} else {
				echo "<button class='btn btn-primary btn-retour' onclick='liste()'>&larr;&nbsp; Retour aux résultats : spécialités</button>";
			}
		?>
		</p>
		<?php if ($origine !== 'accueil') { ?>
		<p class="text-center"><button class="btn btn-primary btn-retour" onclick="questionnaire()">&larr; Retour aux critères</button></p>
		<?php } ?>
		<?php } ?>
		<?php include "php/retour-classification.php"; ?>
		<p class="text-center"><a class="retour-accueil" href="choix-specialite-chu-celine-ecn.php">&larr; Retour à l'accueil</a></p>
	</footer>

	<?php
		// librairies javascript nécessaires à l'application (jquery + popper + bootstrap)
		include "php/librairie.php";
	?>
	
	<!-- tooltip bootstrap -->
	<script>
		$(function () {
		  $('g a').tooltip()
		})
	</script>

	<!-- navigation -->
	<script>
		function comparer() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('comparer-specialites.php', array_merge(['rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe], getRangModeQueryParam($rangMode['mode'])))) . ";";
			?>
		}

		//pour basculer sur l'affichage en tableau
		function tableau() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('tableau-specialite.php', array_merge(['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine], getRangModeQueryParam($rangMode['mode'])))) . ";";
			?>
		}

		// pour retourner au détail format liste
		function detail() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('detail-specialite-questionnaire.php', array_merge(['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'depuis' => $depuis, 'origine' => $origine], getRangModeQueryParam($rangMode['mode'])))) . ";";
			?>
		}

		// pour retourner à la liste des résultats
		function liste() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('liste-specialite.php', array_merge(['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine], getRangModeQueryParam($rangMode['mode'])))) . ";";
			?>
		}

		// pour retourner à la page d'évolution des postes
		function statistiques() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('statistiques-postes.php', ['code' => $code])) . ";";
			?>
		}

		// pour retourner au questionnaire
		function questionnaire() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('questionnaire-choix-specialite.php', ['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine])) . ";";
			?>
		}
	</script>

	<!-- gestion du symbole + et - -->
	<script>	
		$('#detail').on('show.bs.collapse', function () {
			$("#symbole").toggleClass('fa-plus-circle fa-minus-circle');
		})
		$('#detail').on('hide.bs.collapse', function () {
			$("#symbole").toggleClass('fa-minus-circle fa-plus-circle');
		})
	</script>
  </body>
</html>