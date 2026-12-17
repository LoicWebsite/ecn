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
    <meta name="description" content="<?php echo $specialiteConnue ? escapeHtml("Postes, rang du dernier et CHU pour la spécialité " . $libelleSeo . " aux EDN : places ouvertes et rangs limites par CHU.") : "Détail d'une spécialité d'internat aux EDN : postes ouverts, rang du dernier admis et CHU concernés, d'après les arrêtés du Journal Officiel."; ?>">

	<?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";
	
        // Google Analytics
		include "php/GoogleAnalytics.php";
	?>
    
	<title><?php echo $specialiteConnue ? escapeHtml("Spécialité " . $libelleSeo . " : postes, rangs et CHU | EDN") : "Détail d'une spécialité d'internat : postes et rangs | EDN"; ?></title>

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
  <body id="hautdepage" class="presentation-detail" data-spy="scroll" data-target="#navigation" data-offset="0">

	<?php
		include "php/menu-questionnaire.php";
		require_once "php/controleParametre.php";
		require_once "php/fonctionECN.php";
	?>
	
	<?php
		include "php/fil-specialite.php";
		include "php/entete-page.php";
	?>
		
	<!-- affichage du détail d'une spécialité -->		
	<?php
		$presentationDetailQuestionnaire = true;
		include "php/detail.php";
	?>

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
	
	<!-- activation tooltip bootstrap -->
	<script>
		$(function () {
			$('[data-toggle="tooltip"]').tooltip()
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
				echo "window.location.href=" . json_encode(buildSafeUrl('tableau-specialite.php', array_merge(['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine], getRangModeQueryParam($rangMode['mode']))) ) . ";";
			?>
		}

		// pour aller au détail format carte
		function carte() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('carte-chu.php', array_merge(['page' => 'poste', 'code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'depuis' => $depuis, 'origine' => $origine], getRangModeQueryParam($rangMode['mode']))) ) . ";";
			?>
		}

		// pour retourner à la liste des résultats
		function liste() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('liste-specialite.php', array_merge(['code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe, 'origine' => $origine], getRangModeQueryParam($rangMode['mode']))) ) . ";";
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

  </body>
</html>