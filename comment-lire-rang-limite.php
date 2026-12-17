<!doctype html>
<html lang="fr" prefix="og: http://ogp.me/ns#">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Comprendre le rang limite des spécialités et des CHU aux EDN, et s'en servir pour construire ses voeux.">

	<?php
		include "php/favicon.php";
		include "php/GoogleAnalytics.php";
	?>

    <title>Comment lire un rang limite aux EDN | EDN</title>

	<meta property="og:title" content="Comment lire un rang limite aux EDN | EDN" />
	<meta property="og:description" content="Comprendre le rang limite des spécialités et des CHU aux EDN, et s'en servir pour construire ses voeux." />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="https://loic.website/ECN/comment-lire-rang-limite.php" />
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
		$titrePage = "Comment lire un rang limite";
		$etapePage = "Lire un rang limite";
		include "php/entete-page.php";
	?>

	<div class="container">
		<h2 class="h6 mt-4">Que signifie « rang du dernier » ?</h2>
		<p>Sur ce site, les expressions <strong>« rang limite »</strong> et <strong>« rang du dernier »</strong> désignent la même chose : le rang du dernier candidat affecté à une spécialité, ou à cette spécialité dans un CHU, pour une année donnée. Pour cette année-là, un candidat mieux classé aurait pu l'obtenir ; un candidat moins bien classé, non.</p>
		<h2 class="h6 mt-4">Pourquoi n'est-ce qu'un repère ?</h2>
		<ul>
			<li>Il <strong>varie d'une année à l'autre</strong> avec le nombre de postes et le choix des candidats.</li>
			<li>Il dépend du nombre de postes : voyez leur <a href="statistiques-postes.php">évolution</a>. Plus ils baissent, plus le rang limite a tendance à descendre.</li>
			<li>Depuis 2024, le rang est <strong>propre à chaque groupe de spécialités</strong> : on ne peut pas comparer un rang entre deux groupes différents.</li>
		</ul>
		<h2 class="h6 mt-4">Comment construire ses voeux ?</h2>
		<ul>
			<li>Prévoir des voeux <strong>ambitieux</strong>, des voeux <strong>réalistes</strong> (rang limite proche du vôtre) et des voeux <strong>de secours</strong> (marge confortable).</li>
			<li>Regarder plusieurs années et la tendance des postes plutôt qu'une seule valeur.</li>
			<li>Ne pas se censurer : le rang limite d'une année ne garantit rien pour la suivante.</li>
		</ul>
		<p class="text-muted">Ce site donne des repères issus du Journal Officiel. Il ne remplace pas les informations officielles du CNG.</p>
	</div>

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
