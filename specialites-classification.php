<!doctype html>
<html lang="fr" prefix="og: http://ogp.me/ns#">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Les 44 spécialités d'internat accessibles après les EDN, classées par type et lieu d'exercice, avec leurs acronymes.">

	<?php
		include "php/favicon.php";
		include "php/GoogleAnalytics.php";
	?>

    <title>Liste des spécialités d'internat et acronymes | EDN</title>

	<meta property="og:title" content="Liste des spécialités d'internat et acronymes | EDN" />
	<meta property="og:description" content="Les 44 spécialités d'internat accessibles après les EDN, classées par type et lieu d'exercice, avec leurs acronymes." />
	<meta property="og:type" content="website" />
	<meta property="og:url" content="https://loic.website/ECN/specialites-classification.php" />
	<meta property="og:site_name" content="Simulateur choix spécialités EDN-ECOS" />
	<meta property="og:image" content="https://loic.website/ECN/image/interne.jpg" />

	<?php
		include "php/style.php";
	?>

	<style>
		td {
			cursor: default;
		}
		.custom-control-label { color:#808080; }
		@media (min-width: 768px) {
			#vueGroupe { column-count:2; column-gap:2rem; }
		}
		.groupe-bloc { break-inside:avoid; margin-bottom:1.5rem; border:1px solid #666666; background-color:#fff; }
		.groupe-bloc table { margin:0; }
		.groupe-bloc td, .groupe-bloc th { border-left-style:hidden; border-right-style:hidden; }
		.groupe-bloc tbody tr:last-child td { border-bottom-style:hidden; }
		.groupe-bloc .simuler { margin:0; padding:.4rem .75rem; text-align:right; border-top:1px dashed #adb5bd; background-color:#f8f9fa; }
		.compteur { font-size:0.8rem; color:#6c757d; }
	</style>
  </head>
  <body id="hautdepage" data-spy="scroll" data-target="#navigation" data-offset="0">

	<?php
		include "php/menu-questionnaire.php";

		// groupes de spécialités (colonne Specialite.Groupe) : la vue par groupe est masquée si indisponible
		require_once "php/controleParametre.php";
		require_once "php/fonctionECN.php";
		$specialitesParGroupe = [];
		try {
			$db = openDatabase();
			$lignes = $db->query("SELECT CodeSpecialite, Groupe FROM Specialite WHERE Groupe IS NOT NULL ORDER BY CodeSpecialite")->fetchAll(PDO::FETCH_ASSOC);
			foreach ($lignes as $ligne) {
				$specialitesParGroupe[$ligne['Groupe']][] = $ligne['CodeSpecialite'];
			}
		} catch (Exception $e) {
			$specialitesParGroupe = [];
		}
	?>

	<?php
		$titrePage = "Les 44 spécialités et leurs acronymes";
		$etapePage = "Spécialités";
		include "php/entete-page.php";
	?>

	<div id="specialite" class="container">
		<?php if (count($specialitesParGroupe) > 0) { ?>
		<p>
			<button id="btnType" class="btn btn-secondary btn-sm" disabled title="Classement par type de spécialité et lieu d'exercice"><i class="bi bi-grid"></i> &nbsp;Par type</button>
			&nbsp; <button id="btnGroupe" class="btn btn-primary btn-sm" title="Depuis 2024, le rang à l'EDN est propre à chaque groupe de spécialités"><i class="bi bi-collection"></i> &nbsp;Par groupe</button>
		</p>
		<?php } ?>
		<div id="vueSite">		
		<table id="table1" class="table-hover" style="width:100%;">
		<caption style='caption-side:top;'>Sélectionnez <i class='bi bi-cursor-fill' aria-hidden='true'></i> une spécialité pour voir ses CHU.</caption>
			<thead class="text-center">
				<tr>
					<th colspan=2  style="width:47.5%">Spécialités Chirurgicales</th>
					<th style="width:5%;" class="milieu">&nbsp;</th>
					<th colspan=2 style="width:47.5%;">Spécialités Chirurgicales et Médicales (mixtes)</th>
					<th class="milieu"></th>
				</tr>
				<tr>
					<th colspan=2 class="sousTitre">à l'hôpital</th>
					<th class="milieu sousTitre" style="background-color:transparent;">&nbsp;</th>
					<th colspan=2 class="sousTitre">en libéral / ville (mixte)</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td class="acronyme">CMF</td>
					<td>Chirurgie maxillo-faciale</td>
					<td class="milieu"></td>
					<td class="acronyme">GYO</td>
					<td class="derniereColonne">Gynécologie obstétrique</td>
					<td class="milieu"></td>
				</tr>
				<tr>
					<td class="acronyme">COR</td>
					<td>Chirurgie orale</td>
					<td class="milieu"></td>
					<td class="acronyme">OPH</td>
					<td class="derniereColonne">Ophtalmologie</td>
					<td class="milieu"></td>
				</tr>
				<tr>
					<td class="acronyme">COT</td>
					<td>Chirurgie orthopédique et traumatologique</td>
					<td class="milieu"></td>
					<td class="acronyme">ORL</td>
					<td class="derniereColonne">Oto-rhino-laryngologie - chirurgie cervico-faciale</td>
					<td class="milieu"></td>
				</tr>
				<tr>  
					<td class="acronyme">CPD</td>
					<td>Chirurgie pédiatrique</td>
					<td class="milieu"></td>
					<td class="acronyme bas">URO</td>
					<td class="bas derniereColonne">Urologie</td>
					<td class="milieu"></td>
				</tr>
				<tr>  
					<td class="acronyme">CPR</td>
					<td>Chirurgie plastique, reconstructrice et esthétique</td>
				</tr>
				<tr>  
					<td class="acronyme">CTC</td>
					<td>Chirurgie thoracique et cardiovasculaire</td>
				</tr>
				<tr>  
					<td class="acronyme">CVA</td>
					<td>Chirurgie vasculaire</td>
				</tr>
				<tr>  
					<td class="acronyme">CVD</td>
					<td>Chirurgie viscérale et digestive</td>
				</tr>
				<tr>  
					<td class="acronyme bas">NCU</td>
					<td class="bas">Neurochirurgie</td>
				</tr>
				<tr><td class="acronyme premiereColonne"></td></tr>
			</tbody>
		</table>
		<br/>

		<table class="table-hover" style="width:100%;">
			<thead class="text-center" style='background-color:Beige'>
				<tr>
					<th colspan=6 style="width:100%;">Spécialités Médicales</th>
					<th class="milieu"></th>
				</tr>
				<tr>
					<th colspan=2 class="sousTitre">à l'hôpital</th>
					<th colspan=2 class="sousTitre">en libéral / ville (mixte)</th>
					<th colspan=2 class="sousTitre">autre</th>
				</tr>
				<tr>
					<th colspan=2 class="type">spécialités d'organes</th>
					<th colspan=2 class="type">spécialités d'organes</th>
					<th colspan=2 class="type">spécialités transversales</th>
				</tr>
			</thead>
			<tbody>

				<tr>
					<td class="acronyme">NEP</td>
					<td>Néphrologie</td>
					<td class="acronyme">DVE</td>
					<td>Dermatologie et vénéréologie</td>
					<td class="acronyme">MTR</td>
					<td class="derniereColonne">Médecine et santé au travail</td>
					<td class="milieu"></td>
				</tr>
				<tr>
					<th colspan=2 class="type">spécialités transversales</th>
					<td class="acronyme">EDN</td>
					<td>Endocrinologie-diabétologie-nutrition</td>
					<td class="acronyme bas">SPU</td>
					<td class="bas derniereColonne">Santé publique</td>
					<td class="milieu"></td>
				</tr>

				<tr>
					<td class="acronyme">ARE</td>
					<td>Anesthésie-réanimation</td>
					<td class="acronyme">GYM</td>
					<td>Gynécologie médicale</td>
				</tr>
				<tr>
					<td class="acronyme">GEN</td>
					<td>Génétique médicale</td>
					<td class="acronyme">HGE</td>
					<td>Hépato-gastro-entérologie</td>
				</tr>
				<tr>  
					<td class="acronyme">HEM</td>
					<td>Hématologie</td>
					<td class="acronyme">MCA</td>
					<td>Médecine cardiovasculaire</td>
				</tr>
				<tr>  
					<td class="acronyme">MII</td>
					<td>Médecine interne et immunologie clinique</td>
					<td class="acronyme">MVA</td>
					<td>Médecine vasculaire</td>
				</tr>
				<tr>  
					<td class="acronyme">MIR</td>
					<td>Médecine intensive-réanimation</td>
					<td class="acronyme">NEU</td>
					<td>Neurologie</td>
				</tr>
				<tr>  
					<td class="acronyme">MIT</td>
					<td>Maladies infectieuses et tropicales</td>
					<td class="acronyme">PNE</td>
					<td>Pneumologie</td>
				</tr>
				<tr>  
					<td class="acronyme">MLE</td>
					<td>Médecine légale et expertises médicales</td>
					<td class="acronyme bas">RHU</td>
					<td class="bas">Rhumatologie</td>
				</tr>
				<tr>  
					<td class="acronyme">MPR</td>
					<td>Médecine physique et de réadaptation</td>
					<th colspan=2 class="type">spécialités transversales</th>
				</tr>
				<tr>  
					<td class="acronyme">MUR</td>
					<td>Médecine d’urgence</td>
					<td class="acronyme">ACP</td>
					<td>Anatomie et cytologie pathologiques</td>
				</tr>
				<tr>  
					<td class="acronyme bas">NUC</td>
					<td class="bas">Médecine nucléaire</td>
					<td class="acronyme">ALL</td>
					<td>Allergologie</td>
				</tr>
				<tr>  
					<td class="premiereColonne"></td>
					<td class="premiereColonne"></td>
					<td class="acronyme">BM</td>
					<td>Biologie médicale</td>
				</tr>
				<tr>  
					<td class="premiereColonne"></td>
					<td class="premiereColonne"></td>
					<td class="acronyme">GER</td>
					<td>Gériatrie</td>
				</tr>
				<tr>  
					<td class="premiereColonne"></td>
					<td class="premiereColonne"></td>
					<td class="acronyme">MGE</td>
					<td>Médecine générale</td>
				</tr>
				<tr>  
					<td class="premiereColonne"></td>
					<td class="premiereColonne"></td>
					<td class="acronyme">ONC</td>
					<td>Oncologie</td>
				</tr>
				<tr>  
					<td class="premiereColonne"></td>
					<td class="premiereColonne"></td>
					<td class="acronyme">PED</td>
					<td>Pédiatrie</td>
				</tr>
				<tr>  
					<td class="premiereColonne"></td>
					<td class="premiereColonne"></td>
					<td class="acronyme">PSY</td>
					<td>Psychiatrie</td>
				</tr>
				<tr>  
					<td class="premiereColonne"></td>
					<td class="premiereColonne"></td>
					<td class="acronyme bas">RAI</td>
					<td class="bas">Radiologie et imagerie médicale</td>
				</tr>
				<tr><td class="acronyme premiereColonne"></td></tr>
			</tbody>
		</table>
		</div>

		<?php if (count($specialitesParGroupe) > 0) { ?>
		<div id="vueGroupeEntete" style="display:none;">
			<p class="text-muted">Sélectionnez <i class="bi bi-cursor-fill" aria-hidden="true"></i> une spécialité pour voir ses CHU.</p>
		</div>
		<div id="vueGroupe" style="display:none;">
			<?php
				foreach ($groupesSpecialite as $cle => $libelleGroupe) {
					if (empty($specialitesParGroupe[$cle])) {
						continue;
					}
					echo "<div class='groupe-bloc'><table class='table-hover' style='width:100%;'>";
					echo "<thead><tr><th colspan='2' class='sousTitre'>" . escapeHtml($libelleGroupe) . "</th></tr></thead><tbody>";
					foreach ($specialitesParGroupe[$cle] as $code) {
						echo "<tr><td class='acronyme' style='width:4.5em;'>" . escapeHtml($code) . "</td><td>" . escapeHtml(getLibelleSpecialite($code)) . "</td></tr>";
					}
					echo "</tbody></table>";
					echo "<p class='simuler'><a href='questionnaire-choix-specialite.php?groupe=" . urlencode($cle) . "&amp;origine=classification'>Simuler ce groupe <i class='bi bi-arrow-right' aria-hidden='true'></i></a></p></div>";
				}
			?>
		</div>
		<?php } ?>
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

	<script>

		// Utilise le code stable de la ligne plutôt que le libellé (apostrophes/accentuations).
		$(document).ready(function(){
			$('[data-toggle="tooltip"]').tooltip();
			// mémorise le choix d'affichage pour le retrouver au retour sur la page
			function afficher(parGroupe) {
				$('#btnGroupe').prop('disabled', parGroupe).toggleClass('btn-secondary', parGroupe).toggleClass('btn-primary', !parGroupe);
				$('#btnType').prop('disabled', !parGroupe).toggleClass('btn-secondary', !parGroupe).toggleClass('btn-primary', parGroupe);
				$('#vueGroupe, #vueGroupeEntete').toggle(parGroupe);
				$('#vueSite').toggle(!parGroupe);
				try { localStorage.setItem('classificationSpecialites', parGroupe ? 'groupe' : 'site'); } catch (e) {}
			}
			$('#btnGroupe').click(function(){ afficher(true); });
			$('#btnType').click(function(){ afficher(false); });
			try {
				if ($('#btnGroupe').length && (new URLSearchParams(window.location.search).get('vue') === 'groupe' || localStorage.getItem('classificationSpecialites') === 'groupe')) {
					afficher(true);
				}
			} catch (e) {}
			$('table td').click(function(){
				var cellule = $(this);
				if (cellule.hasClass('milieu')) {
					return;
				}
				var acronyme = cellule.hasClass('acronyme')
					? cellule
					: cellule.prevAll('td.acronyme').first();
				var codeSpecialite = acronyme.text().trim();
				if (codeSpecialite != '') {
					window.location.href='detail-specialite-simulateur.php?code=' + encodeURIComponent(codeSpecialite);
				}
			});
		});

	</script>
  </body>
</html>
