<!doctype html>
<html lang="fr" prefix="og: http://ogp.me/ns#">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Quelles spécialités et quels CHU pour mon rang aux EDN ? Simulateur gratuit et indépendant, avec les rangs limites et l'évolution des postes depuis 2020.">

	<?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";

        // Google Analytics
		include "php/GoogleAnalytics.php";
	?>

    <title>Choisir sa spécialité et son CHU après les EDN-ECOS | Simulateur indépendant</title>

	<!-- Open Graph / Facebook / LinkedIn / Discord -->
	<meta property="og:title" content="Choisir sa spécialité et son CHU après les EDN-ECOS" />
	<meta property="og:description" content="Simulateur indépendant : spécialités et CHU accessibles selon votre rang EDN-ECOS, rangs limites du Journal Officiel et évolution des postes. Données démographiques et historiques depuis 2017." />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="https://loic.website/ECN/choix-specialite-chu-celine-ecn.php" />
	<meta property="og:site_name" content="Simulateur choix spécialités EDN-ECOS" />
	<meta property="og:image" content="https://loic.website/ECN/image/ecn.webp" />
<!-- 
	<meta property="og:image:width" content="1200" />
	<meta property="og:image:height" content="630" />
 -->

	<meta property="og:image:type" content="image/jpeg" />
	<meta property="og:image:alt" content="Choix de spécialité d'internat" />
	<meta property="og:locale" content="fr_FR">

	<!-- Twitter Card -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:url" content="https://loic.website/ECN/">
	<meta name="twitter:title" content="Choisir sa spécialité et son CHU après les EDN-ECOS">
	<meta name="twitter:description" content="Simulateur indépendant : spécialités et CHU accessibles selon votre rang EDN-ECOS, rangs limites du Journal Officiel et évolution des postes. Données démographiques et historiques depuis 2017.">
	<meta name="twitter:image" content="https://loic.website/ECN/image/ecn.webp">

	<!-- Schema.org JSON-LD -->
	<script type="application/ld+json">
	{
	"@context": "https://schema.org",
	"@graph": [
		{
		"@type": "WebSite",
		"@id": "https://loic.website/ECN/#website",
		"url": "https://loic.website/ECN/",
		"name": "Simulateur EDN / ECOS et Statistiques Médicales",
		"description": "Outil gratuit pour aider les étudiants en médecine à préparer les EDN-ECOS : simulateur de choix de spécialités et de CHU par rang, démographie médicale et données historiques.",
		"inLanguage": "fr-FR",
		"author": {
			"@type": "Person",
			"name": "Loïc"
		}
		},
		{
		"@type": "Dataset",
		"@id": "https://loic.website/ECN/#dataset",
		"name": "Données historiques et démographiques EDN-ECOS (2017-2026)",
		"description": "Statistiques des choix de spécialités, rangs limites et données de démographie médicale issus des examens nationaux (EDN-ECOS) depuis 2017.",
		"url": "https://loic.website/ECN/",
		"license": "https://creativecommons.org/licenses/by-nc-sa/4.0/",
		"inLanguage": "fr-FR",
		"temporalCoverage": "2017/2026",
		"isAccessibleForFree": true,
		"creator": {
			"@type": "Person",
			"name": "Loïc"
		},
		"keywords": [
			"EDN",
			"ECOS",
			"médecine",
			"simulateur",
			"rang limite",
			"dernier admis",
			"spécialités médicales",
			"CHU",
			"démographie médicale"
		]
		}
	]
	}
	</script>

	<?php
		// styles nécessaires à l'application (bootstrap + fontawasome + ECN)
		include "php/style.php";
	?>

	<style>
		.carte-accueil {
			display: block;
			height: 100%;
			padding: 1rem 1.25rem;
			border: 1px solid #dee2e6;
			border-radius: .5rem;
			background-color: #f8f9fa;
			color: inherit;
			text-decoration: none;
			transition: border-color .2s, box-shadow .2s;
		}
		.carte-accueil:hover, .carte-accueil:focus {
			border-color: #483d8b;
			box-shadow: 0 .25rem .75rem rgba(72, 61, 139, .15);
			color: inherit;
			text-decoration: none;
		}
		.carte-accueil:focus-visible {
			outline: 2px solid #483d8b;
			outline-offset: 2px;
		}
		.carte-accueil .h6 {
			margin-bottom: .25rem;
			color: #483d8b;
			font-size: 1.05rem;
		}
		.carte-accueil p {
			margin-bottom: 0;
			color: #495057;
			font-size: .95rem;
		}
		.carte-principale {
			padding: 1.5rem;
			border: 1px solid #ced4da;
			border-left: 6px solid #5a6c7d;
			border-radius: .5rem;
			background-color: #f1f5fa;
		}
	</style>

  </head>
  <body id="hautdepage" data-spy="scroll" data-target="#navigation" data-offset="0">

	<!-- menu d'accueil -->
	<?php
		include "php/menu-questionnaire.php";
	?>

	<header class="container" style="padding-top:96px; padding-bottom:1.5rem;">
		<h1 class="h3 text-center mb-3">Choisir sa <strong>spécialité</strong> et son <strong>CHU</strong> après les EDN-ECOS</h1>
		<p class="text-center text-muted mb-0">Rangs limites et postes officiels, pour préparer ses voeux.</p>
	</header>

	<!-- accès principal au simulateur -->
	<section id="simulateur" class="container ancre">
		<div class="carte-principale">
			<h2 class="h5 mb-3">Je veux préparer mes choix d'internat</h2>
			<p class="mb-3">Avec mon rang et mes critères, quelles spécialités et quels CHU puis-je envisager ?</p>
			<a href="questionnaire-choix-specialite.php" class="btn btn-primary">Simuler mes possibilités</a>
			<p class="mb-0 mt-3 text-muted">44 spécialités &middot; 28 CHU &middot; rangs limites &middot; postes &middot; CESP</p>
			<p class="mb-0 mt-2 text-muted">Je peux commencer sans connaître mon classement définitif.</p>
		</div>
	</section>

	<!-- accès aux ressources -->
	<section id="explorer" class="container ancre">
		<h2 class="h5 mt-5 mb-5">Je souhaite mieux connaître les spécialités et les possibilités d'exercice</h2>
		<div class="row">
			<div class="col-md-6 mb-3">
				<a class="carte-accueil" href="specialites-classification.php">
					<div class="h6"><i class="bi bi-bullseye" aria-hidden="true"></i> Découvrir les spécialités</div>
					<p>Explorez les 44 spécialités et ouvrez vos choix sans a priori.</p>
				</a>
			</div>
			<div class="col-md-6 mb-3">
				<a class="carte-accueil" href="liste-CHU.php?origine=accueil">
					<div class="h6"><i class="bi bi-geo-alt" aria-hidden="true"></i> Découvrir les CHU</div>
					<p>Explorez les spécialités proposées dans chaque CHU, en liste ou sur la carte.</p>
				</a>
			</div>
			<div class="col-md-6 mb-3">
				<a class="carte-accueil" href="statistiques-postes.php">
					<div class="h6"><i class="bi bi-graph-up" aria-hidden="true"></i> Evolution des postes</div>
					<p>Suivez les tendances par spécialité depuis 2020.</p>
				</a>
			</div>
			<div class="col-md-6 mb-3">
				<a class="carte-accueil" href="demographie-medecin.php">
					<div class="h6"><i class="bi bi-people" aria-hidden="true"></i> Démographie médicale</div>
					<p>Ages, densité et effectifs par spécialité et territoire.</p>
				</a>
			</div>
			<div class="col-md-6 mb-3">
				<a class="carte-accueil" href="simulateur-excel.php">
					<div class="h6"><i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> Je préfère Excel</div>
					<p>Téléchargez le simulateur Excel ou OpenOffice.</p>
				</a>
			</div>
		</div>
		<p id="plus" class="mb-2 ancre"><i class="bi bi-book" aria-hidden="true"></i> <a href="comment-lire-rang-limite.php">Comment lire un rang limite</a> : un repère (pas une garantie) pour construire ses voeux.</p>
	</section>

	<!-- nouveautés -->
	<section id="actualite" class="container ancre">
		<h2 class="h5 mt-5 mb-3">Nouveautés</h2>
		<ul>
			<li><strong>Rangs limites 2026</strong> disponibles dans le <a href="questionnaire-choix-specialite.php">simulateur en ligne</a> et dans les versions Excel et OpenOffice.</li>
			<li><strong>Groupes de spécialités</strong> : filtrez par groupe dans les critères du <a href="questionnaire-choix-specialite.php">simulateur</a>.</li>
			<li><strong>Évolution des postes</strong> depuis 2020 : <a href="statistiques-postes.php">tendances par spécialité</a>, également visibles sur chaque fiche spécialité.</li>
		</ul>
	</section>

	<!-- sources -->
	<section id="sources" class="container ancre">
		<h2 class="h5 mt-5 mb-3">Sources et fiabilité</h2>
		<p>Les rangs limites et les postes proviennent du <strong>Journal Officiel</strong> et du <strong>CNG Santé</strong>. Le détail des spécialités vient du guide de l'ISNI, et les revenus en libéral de l'UNASA et de la CARMF. Les données sont mises à jour chaque année après les résultats de l'appariement.</p>
		<p>Ce simulateur ne décrit pas les spécialités ni les CHU : pour cela, consultez le <a href="https://www.isni.fr/sinformer/futur-interne" target="_blank" rel="noopener noreferrer"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> guide des villes et des spécialités de l'ISNI</a>.</p>
		<p>Dans un souci de transparence, le code source et les données sont publics : <a href="https://github.com/LoicWebsite/ecn/blob/main/README.md" target="_blank" rel="noopener noreferrer"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> voir le projet sur GitHub</a>.</p>
		<p class="text-muted"><strong>Disclaimer</strong> : malgré le soin apporté à ce site, des erreurs résiduelles sont possibles. Les données restent sous la responsabilité de leurs sources respectives.</p>
	</section>

	<!-- à propos -->
	<section id="propos" class="container ancre">
		<h2 class="h5 mt-5 mb-3">À propos</h2>
		<p>Je suis le père d'un étudiant qui était en 6ème année de médecine. À force de parler avec lui de ses choix de spécialités et de CHU, j'ai écrit ce simulateur pour l'aider à <strong>se projeter dans une spécialité et un CHU</strong>, sans nécessairement connaître son rang et sans attendre les simulations d'appariement. Ce n'est pas un site commercial : je le partage bénévolement pour qu'il soit utile à d'autres étudiants.</p>
	</section>

	<section id="initiatives-benevoles" class="container ancre">
		<h2 class="h5 mt-5 mb-3">Une autre ressource pour les étudiants</h2>
		<ul>
			<li>
				<a href="https://picat.fr/blog.html" target="_blank" rel="noopener noreferrer"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Le Blog de Léo Picat</a> : retour d'expérience et conseils méthodologiques pour l'externat, les EDN et les ECOS, avec notamment un paquet de cartes de révision Anki en libre accès.
			</li>
		</ul>
	</section>

	<section id="contact" class="container ancre">
		<h2 class="h5 mt-5 mb-3">Contact</h2>
		<p>Remarques, suggestions, bug rencontré ? Écrivez-moi, je m'efforcerai de répondre dans la mesure de mon temps disponible.</p>
		<p>
			<a href="mailto:contact@loic.website?subject=Demande&nbsp;d&apos;information"><i class="bi bi-envelope-fill" aria-hidden="true"></i>&nbsp; Contactez-moi par email</a>
			&nbsp;&middot;&nbsp;
			<a href="https://www.facebook.com/SpecialitesECN/" target="_blank" rel="noopener noreferrer"><i class="bi bi-facebook" aria-hidden="true"></i>&nbsp; Page Facebook</a>
		</p>
	</section>

	<footer id="merci" class="container ancre">
		<br/>
		<h2 class="h5">Bonne chance pour les EDN et ECOS, puis pour l'internat !</h2>
		<br/>
	</footer>

	<?php
		// librairies javascript nécessaires à l'application (jquery + popper + bootstrap)
		include "php/librairie.php";
	?>

  </body>
</html>
