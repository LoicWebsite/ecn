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
		// Balise canonique pour éviter les doublons dus aux paramètres d'URL
		include "php/canonical.php";
	?>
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
		$filPage = [['libelle' => 'Spécialités', 'action' => 'home()']];
		$titrePage = 'CHU pour la spécialité : ' . getLibelleSpecialite($code);
		$etapePage = getLibelleSpecialite($code);
		include "php/entete-page.php";
	?>
	
	<!-- affichage du détail d'une spécialité -->		
	<?php
		require_once "php/controleParametre.php";
		require_once "php/fonctionECN.php";
		$presentationDetailQuestionnaire = true;
		include "php/detail.php";
	?>

	<!-- retour en arrière vers le formulaire -->
	<footer style='margin-top:40px; margin-bottom:80px;'>
		<br/>
		<p class=text-center>
			<button class="btn btn-primary btn-retour" onclick="home()">&larr;&nbsp; Retour à la liste des spécialités</button>
		</p>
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
	
	<script>
		// rend le menu Spécialité actif
		document.addEventListener("DOMContentLoaded", function() {
			// Sélectionne l'élément par son ID
			const specialiteElement = document.getElementById("specialites");
			// Vérifie si l'élément existe avant d'ajouter la classe
			if (specialiteElement) {
				specialiteElement.classList.add("active");
			}
		});
	</script>

	<!-- navigation -->
	<script>
		// pour retourner à la page principale
		function home() {
			<?php
				echo "window.location.href='specialites-classification.php';";
			?>
		}
		
		// pour aller au détail format carte
		function carte() {
			<?php
				echo "window.location.href=" . json_encode(buildSafeUrl('carte-chu-simulateur.php', array_merge(['page' => 'poste', 'code' => $code, 'rang' => $rang, 'reference' => $reference, 'type' => $type, 'cesp' => $cesp, 'lieu' => $lieu, 'internat' => $internat, 'benefice' => $benefice, 'groupe' => $groupe], getRangModeQueryParam($rangMode['mode']))) ) . ";";
			?>
		}
	</script>
	

  </body>
</html>