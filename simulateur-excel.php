<!doctype html>
<html lang="fr" prefix="og: http://ogp.me/ns#">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Téléchargez le simulateur Excel ou OpenOffice pour explorer les spécialités et CHU accessibles selon votre rang aux EDN.">

	<?php
		include "php/favicon.php";
		include "php/GoogleAnalytics.php";
	?>

    <title>Simulateur Excel et OpenOffice de choix de spécialité et de CHU | EDN</title>

	<meta property="og:title" content="Simulateur Excel et OpenOffice de choix de spécialité et de CHU | EDN" />
	<meta property="og:description" content="Téléchargez le simulateur Excel ou OpenOffice pour explorer les spécialités et CHU accessibles selon votre rang aux EDN." />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="https://loic.website/ECN/simulateur-excel.php" />
	<meta property="og:site_name" content="Simulateur choix spécialités EDN-ECOS" />
	<meta property="og:image" content="https://loic.website/ECN/image/interne.jpg" />

	<?php
		include "php/style.php";
	?>

	<style>
		td {
			cursor: default;
		}
		.compteur { font-size:0.8rem; color:#6c757d; }
	</style>
  </head>
  <body id="hautdepage" data-spy="scroll" data-target="#navigation" data-offset="0">

	<?php
		include "php/menu-questionnaire.php";
	?>

	<?php
		$titrePage = "Simulateur Excel et OpenOffice";
		$etapePage = "Simulateur Excel";
		include "php/entete-page.php";
	?>

	<div class="container">
		<p class="text-center">Version tableur du simulateur, à télécharger : elle fonctionne hors ligne et permet de préparer sa liste de voeux. La <a href="questionnaire-choix-specialite.php">version en ligne</a> est mise à jour en premier et propose des fonctions supplémentaires (groupes de spécialités, évolution des postes).</p>
	</div>

	<div id="telecharger" class="container ancre">
		<br/>
    	<h2 class="h4" style="text-align:left">Télécharger</h2>
		<br/>
		<p class="text-center h5"><a href="php/download.php?file=Simulation.xlsx" title="télécharger le simulateur de choix de spécialités Excel"><i class="bi bi-file-earmark-arrow-down"></i> &nbsp; &nbsp; Télécharger la version Excel</a></p>
		<p class="text-center"><i>Le mot de passe pour ouvrir le simulateur Excel est "ecn"</i>.<br/>
		<span class="compteur">
		<?php
			$nomFichier = "compteurXLS.txt";
			$fichier = fopen ($nomFichier, "r");
			$record = fread($fichier, filesize($nomFichier));
			fclose ($fichier);
			echo "(" . $record . " téléchargements effectués)";
		?></span>
		</p>
		<br/>
		<p class="text-center h5"><a href="php/download.php?file=Simulation.ods" title="télécharger le simulateur de choix de spécialités Open Office"><i class="bi bi-file-earmark-arrow-down"></i> &nbsp; &nbsp; Télécharger la version Open Office</a></p>
		<p>Pour ceux qui n'ont pas Excel, une version Open Office est également disponible. Elle offre exactement les mêmes fonctionnalités.</p>
		<p class="text-center"><i>Le mot de passe pour ouvrir le simulateur Open Office est également "ecn"</i>.<br/>
		<span class="compteur">
		<?php
			$nomFichier = "compteurODS.txt";
			$fichier = fopen ($nomFichier, "r");
			$record = fread($fichier, filesize($nomFichier));
			fclose ($fichier);
			echo "(" . $record . " téléchargements effectués)";
		?></span>
		</p>
		<br/>
		<p class="text-center"><a href="questionnaire-choix-specialite.php"><i class="bi bi-phone"></i> Pas besoin de télécharger : le simulateur en ligne est plus récent et fonctionne sur smartphone.</a></p>
		<br/>
	</div>

	<div id="apercu" class="container ancre">
		<br/><br/>
		<h2 style="text-align:left;" class="h4">Aperçu du simulateur</h2>
		<br/>
		<div id="carouselExampleIndicators" style="margin:auto;" class="carousel slide text-center col-md-8 col-lg-8" data-ride="carousel">
		  <ol class="carousel-indicators">
			<li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="4"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="5"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="6"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="7"></li>
			<li data-target="#carouselExampleIndicators" data-slide-to="8"></li>
		  </ol>
		  <div class="carousel-inner">
			<div class="carousel-item active">
				<img class="img-fluid" src="image/Carte.png" alt="Carte des CHU et interRégions">
				<div class="carousel-caption">Simulateur Excel - Carte des CHU</div>
			</div>
			<div class="carousel-item">
				<img class="img-fluid" src="image/Specialite.png" alt="Sélection des spécialités d'internat médicales et chirurgicales">
				<div class="carousel-caption">Simulateur Excel - Liste des spécialités d'internat</div>
			</div>
			<div class="carousel-item">
				<img class="img-fluid" src="image/Poste.png" alt="Nombre de postes dipsonibles par spécialités d'internat et CHU">
				<div class="carousel-caption">Simulateur Excel - Nombre de postes d'internat par spécialité et CHU</div>
			</div>
			<div class="carousel-item">
				<img class="img-fluid" src="image/Rang.png" alt="Rang du dernier admis à l'ECN par spcécialité d'internat et CHU'">
				<div class="carousel-caption">Simulateur Excel - Rang derniers admis à l'ECN par spécialité et par CHU</div>
			</div>
			<div class="carousel-item">
				<img class="img-fluid" src="image/Choix.png" alt="Choix des spécialités d'internat et des CHU souhaités par le futur interne de médecine">
				<div class="carousel-caption">Simulateur Excel - Spécialités et CHU visés à l'ECN</div>
			</div>
			<div class="carousel-item">
				<img class="img-fluid" src="image/Synthese.png" alt="Synthèse des spécialités d'internat et des CHU accessibles par le futut inrene en fonction de son rang à l'ECN">
				<div class="carousel-caption">Simulateur Excel - Spécialités et CHU accessibles pour un rang à l'ECN</div>
			</div>
			<div class="carousel-item">
				<img class="img-fluid" src="image/EnLigneCritereListe.png" alt="Critères de sélection des spécialités d'internat">
				<div class="carousel-caption">Simulateur en ligne - Critères de sélection et spécialités correspondantes</div>
			</div>
			<div class="carousel-item">
				<img class="img-fluid" src="image/EnLigneListeDetail.png" alt="Liste et détail des spécialités d'internat correspondant aux critères saisis">
				<div class="carousel-caption">Simulateur en ligne - Liste et détail de la spécialité sélectionnée</div>
			</div>
			<div class="carousel-item">
				<img class="img-fluid" src="image/EnLigneRang.png" alt="Affichage des rangs limites CELINE pour le rang saisi">
				<div class="carousel-caption">Simulateur en ligne - Affichage actualisé des rangs limites CELINE</div>
			</div>
		  </div>
		  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
			<span class="sr-only">Précédent</span>
		  </a>
		  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
			<span class="carousel-control-next-icon" aria-hidden="true"></span>
			<span class="sr-only">Suivant</span>
		  </a>
		</div>
	</div>

	<div id="fonctionnement" class="container ancre">
		<br/><br/>
		<h2 style="text-align:left" class="h4">Comment fonctionne ce simulateur ?</h2>
		<br/>
		<div>
			<p>Le simulateur (Excel et Open Office) contient le rang du dernier admis pour toutes les spécialités et tous les CHU sur les années 2026 à 2017 (les données sont issues du CNG et du Journal Officiel.</p>
			<p>A partir de votre rang espéré, le simulateur met en évidence toutes les spécialités et CHU accessibles.</p>
			
			<p style="margin-bottom:0;">Comment l'utiliser :</p>
			<ol>
				<li>Vous indiquez le <strong>rang</strong> que vous pensez (ou voulez) obtenir aux<strong>EDN/ECOS</strong> dans l'onglet <span class="badge badge-info">2 - Rang candidat</span>.</li>
				<li>Le simulateur affiche les <strong>CHUs et les spécialités accessibles</strong> dans les onglets <span class="badge badge-info">Spécialité</span>, <span class="badge badge-info">Rang 2026</span> à <span class="badge badge-info">Rang 2017</span>, <span class="badge badge-info">Poste 2026</span> à <span class="badge badge-info">Poste 2020</span>, <span class="badge badge-info">CESP 2026</span> à <span class="badge badge-info">CESP 2020</span>. A vous de naviguer, d'analyser et de réfléchir.</li>
			</ol>
			<p><mark style="background-color:Khaki; color:#808080;">Note : seules les cellules avec fond jaune sont saisissables.</mark></p>
			<br/>
						
			<p style="margin-bottom:0;">Pour cibler vos spécialités, et notamment être sûr que vous les avez toutes passées en revue (sans a priori), vous pouvez vous aider de l’onglet <span class="badge badge-info">Spécialité</span> qui liste les <strong>44 spécialités d'internat</strong> accessibles après les EDN/ECOS. Ce tableau permet de sélectionner et de trier les spécialités en fonction :</P>
			<ul style="margin-left:2.5%;">
				<li>du type de spécialité : <strong>médicale</strong>, <strong>chirurgicale</strong> ou mixte</li>
				<li>le lieu d’exercice : en <strong>hôpital</strong>, en <strong>libéral</strong> (en ville) ou mixte</li>
				<li>la <strong>durée de l’internat</strong> : 4, 5 ou 6 ans suivant chaque maquette</li>
				<li>un <strong>niveau de rémunération</strong> pour les spécialités s’exerçantes en libéral</li>
				<li>et pour les spécialités médicales : <strong>spécialité d'organes</strong> ou <strong>spécialité transversale</strong>.</li>
			</ul>
			<p>La <a href="specialites-classification.php">liste des spécialités</a> utilisées par ce simulateur est donnée avec leurs acronymes.</p> 
			<br/>
			
			<p style="margin-bottom:0;">Quand vous avez une petite idée de vos choix possibles, vous pouvez affiner votre simulation tout simplement :</p>
			<ol>
				<li>Vous indiquez vos <strong>spécialités souhaitées</strong> ainsi que vos <strong>CHU visés</strong> dans l'onglet <span class="badge badge-info">1 - Souhait</span>.</li>
				<li>Vous ajustez si besoin votre <strong>rang espéré ou visé</strong> dans l'onglet <span class="badge badge-info">2 - Rang Candidat</span>.</li>
				<li>Le simulateur affiche la <strong>synthèse des choix accessibles</strong> dans l'onglet <span class="badge badge-info">3 - Synthèse</span>.</li>
			</ol>
			<p>Au final vous pouvez avoir un aperçu de la liste de vos voeux dans l'onglet <span class="badge badge-info">4 - Voeux</span>. Et réitérer autant de fois que vous le voulez.</p>
		</div>
	</div>

	<!-- retour à l'accueil -->
	<footer style="margin-top:40px; margin-bottom:80px;">
		<p class="text-center">
			<a class="retour-accueil" href="choix-specialite-chu-celine-ecn.php">&larr; Retour à l'accueil</a>
		</p>
	</footer>

	<?php
		include "php/librairie.php";
	?>
  </body>
</html>
