<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Évolution du nombre de postes d'internat par spécialité depuis 2020 : plus fortes hausses et baisses, d'après les arrêtés du Journal Officiel.">

    <?php
		// favicons générés par https://realfavicongenerator.net
		include "php/favicon.php";

		// Google Analytics
		include "php/GoogleAnalytics.php";
	?>

    <title>Évolution des postes d'internat par spécialité</title>

 	<?php
		// styles nécessaires à l'application (bootstrap + ECN)
		include "php/style.php";

		// Balise canonique pour éviter les doublons dus aux paramètres d'URL
		include "php/canonical.php";
	?>

    <!-- Librairie graphique -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .ligne-variation {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 4px;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
        }
        .ligne-variation:last-child { border-bottom: none; }
        .ligne-variation:hover { background-color: #f8f9fa; }
        .ligne-variation.ligne-active { background-color: #f1f5fa; box-shadow: inset 3px 0 0 #5a6c7d; }
        .ligne-variation.ligne-active .libelle strong { font-weight: 800; }
        .ligne-variation .libelle { flex: 1; min-width: 0; padding-right: 8px; }
        .ligne-variation .detail { white-space: nowrap; text-align: right; }
        .hausse { color: #4f9a63; }
        .baisse { color: #c0645c; }
    </style>
  </head>

  <body id="hautdepage">

	<?php
		include "php/menu-questionnaire.php";
		require_once "php/fonctionECN.php";

		// postes (hors CESP) par spécialité et par année, tous CHU confondus
		$db = openDatabase();
		$specialites = [];
		$annees = [];
		try {
			$stmt = $db->query("SELECT CodeSpecialite, Annee, SUM(Poste) AS postes
				FROM Rang
				WHERE Poste IS NOT NULL AND CodeSpecialite <> 'ATT'
				GROUP BY CodeSpecialite, Annee
				HAVING SUM(Poste) > 0
				ORDER BY CodeSpecialite, Annee");
			while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
				$code = $row['CodeSpecialite'];
				$annee = intval($row['Annee']);
				if (!isset($specialites[$code])) {
					$libelle = getLibelleSpecialite($code);
					if (!mb_detect_encoding($libelle, 'UTF-8', true)) {
						$libelle = mb_convert_encoding($libelle, 'UTF-8', 'ISO-8859-1');
					}
					$specialites[$code] = ['code' => $code, 'libelle' => $libelle, 'postes' => []];
				}
				$specialites[$code]['postes'][$annee] = intval($row['postes']);
				$annees[$annee] = true;
			}
		} catch (PDOException $erreur) {
			echo "<p class='text-center' style='margin-top:80px;'>Erreur SELECT Postes : " . escapeHtml($erreur->getMessage()) . "</p>";
		}
		$annees = array_keys($annees);
		sort($annees);
		usort($specialites, function ($a, $b) { return strcmp($a['libelle'], $b['libelle']); });
		$donnees = ['annees' => $annees, 'specialites' => array_values($specialites)];
		$db = null;
	?>

	<?php
		$filPage = [['libelle' => 'Statistiques']];
		$titrePage = "Évolution des postes d'internat";
		$etapePage = "Évolution des postes";
		include "php/entete-page.php";
	?>

    <main class="container" style="margin-bottom:80px;">

        <section class="border rounded p-3 mt-4">
            <h2 class="h5">Postes par année</h2>
            <select class="custom-select mb-3" id="choixSpecialite" aria-label="Choisir une spécialité"></select>
            <p class="text-center font-weight-bold mb-2" id="resume"></p>
            <div style="position:relative; height:260px;"><canvas id="graphiquePostes"></canvas></div>
            <p class="text-center mt-3 mb-0" id="lienChu" style="display:none;"><a href="#" id="lienChuHref">Voir les CHU de cette spécialité <i class="bi bi-arrow-right" aria-hidden="true"></i></a></p>
        </section>

        <section class="border rounded p-3 mt-4" id="variations">
            <h2 class="h5">Plus fortes variations</h2>
            <div class="form-inline mb-3">
                <label class="mr-2" for="choixAnnee">Entre</label>
                <span id="anneePrecedente" class="mr-2 font-weight-bold"></span>
                <label class="mr-2" for="choixAnnee">et</label>
                <select class="custom-select custom-select-sm" id="choixAnnee"></select>
            </div>
            <p class="small text-muted" id="horsTop" style="display:none;"></p>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <h3 class="h6 hausse">&#9650; Plus fortes hausses</h3>
                    <div id="listeHausses"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <h3 class="h6 baisse">&#9660; Plus fortes baisses</h3>
                    <div id="listeBaisses"></div>
                </div>
            </div>
            <p class="text-muted small mb-0">Classement par variation du nombre de postes. Toucher une spécialité pour afficher son graphique.</p>
        </section>

        <p class="text-muted small mt-4">Source : arrêtés d'affectation publiés au Journal Officiel, postes hors CESP, tous CHU confondus. Les postes ne sont disponibles dans le simulateur que depuis 2020.</p>
        <p class="text-center mt-4"><a class="retour-accueil" href="choix-specialite-chu-celine-ecn.php">&larr; Retour à l'accueil</a></p>
    </main>

	<?php
		// librairies javascript nécessaires à l'application (jquery + popper + bootstrap)
		include "php/librairie.php";
	?>

    <script>
        var donnees = <?php echo json_encode($donnees, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var nombre = new Intl.NumberFormat("fr-FR");
        var graphique = null;

        function postesDe(code) {
            var postes = {};
            donnees.annees.forEach(function (annee) {
                var total = 0, present = false;
                donnees.specialites.forEach(function (s) {
                    if ((code === "" || s.code === code) && s.postes[annee] !== undefined) {
                        total += s.postes[annee];
                        present = true;
                    }
                });
                if (present) { postes[annee] = total; }
            });
            return postes;
        }

        function variationTexte(delta, pourcentage) {
            return (delta > 0 ? "+" : "") + delta + " (" + (delta > 0 ? "+" : "") + pourcentage + " %)";
        }

        function tracer() {
            var code = document.getElementById("choixSpecialite").value;
            var postes = postesDe(code);
            var annees = Object.keys(postes);
            var valeurs = annees.map(function (a) { return postes[a]; });
            var n = annees.length;
            var resume = "";
            if (n >= 2) {
                var delta = valeurs[n - 1] - valeurs[n - 2];
                var pct = Math.round(100 * delta / valeurs[n - 2]);
                resume = nombre.format(valeurs[n - 1]) + " postes en " + annees[n - 1] + " : " + variationTexte(delta, pct) + " vs " + annees[n - 2];
            }
            document.getElementById("resume").textContent = resume;
            document.getElementById("lienChu").style.display = code === "" ? "none" : "";
            document.getElementById("lienChuHref").href = "detail-specialite-questionnaire.php?depuis=statistiques&code=" + encodeURIComponent(code);
            surligner();
            if (graphique) { graphique.destroy(); }
            graphique = new Chart(document.getElementById("graphiquePostes"), {
                type: "bar",
                data: {labels: annees, datasets: [{data: valeurs, backgroundColor: "#8fa9c9"}]},
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {padding: {top: 22}},
                    plugins: {legend: {display: false}},
                    scales: {y: {beginAtZero: true}}
                },
                plugins: [{
                    id: "valeursPostes",
                    afterDatasetsDraw: function (chart) {
                        var ctx = chart.ctx;
                        ctx.save();
                        ctx.fillStyle = "#212529";
                        ctx.font = "bold 13px sans-serif";
                        ctx.textAlign = "center";
                        ctx.textBaseline = "bottom";
                        chart.getDatasetMeta(0).data.forEach(function (barre, i) {
                            ctx.fillText(nombre.format(valeurs[i]), barre.x, barre.y - 4);
                        });
                        ctx.restore();
                    }
                }]
            });
        }

        // met en évidence la ligne de la spécialité choisie, ou signale qu'elle est hors du top 10
        function surligner() {
            var code = document.getElementById("choixSpecialite").value;
            var trouvee = false;
            document.querySelectorAll(".ligne-variation").forEach(function (div) {
                var active = code !== "" && div.dataset.code === code;
                div.classList.toggle("ligne-active", active);
                if (active) { trouvee = true; }
            });
            var annee = document.getElementById("choixAnnee").value;
            var message = document.getElementById("horsTop");
            message.style.display = (code === "" || trouvee) ? "none" : "";
            message.textContent = "Cette spécialité ne figure pas parmi les 10 plus fortes variations entre " + (annee - 1) + " et " + annee + ".";
        }

        function ligne(s, avant, apres) {
            var delta = apres - avant;
            var pct = Math.round(100 * delta / avant);
            var classe = delta > 0 ? "hausse" : "baisse";
            var div = document.createElement("div");
            div.className = "ligne-variation";
            div.dataset.code = s.code;
            div.innerHTML = "<span class='libelle'><strong></strong> <span class='text-muted small'></span></span><span class='detail'><span class='text-muted small'></span> <span class='" + classe + " font-weight-bold'></span></span>";
            div.querySelector("strong").textContent = s.code;
            div.querySelector(".libelle .small").textContent = s.libelle;
            div.querySelector(".detail .small").textContent = avant + " → " + apres;
            div.querySelector(".detail ." + classe).textContent = variationTexte(delta, pct);
            div.addEventListener("click", function () {
                document.getElementById("choixSpecialite").value = s.code;
                tracer();
                window.scrollTo({top: 0, behavior: "smooth"});
            });
            return div;
        }

        function classer() {
            var annee = parseInt(document.getElementById("choixAnnee").value, 10);
            document.getElementById("anneePrecedente").textContent = annee - 1;
            var variations = [];
            donnees.specialites.forEach(function (s) {
                var avant = s.postes[annee - 1], apres = s.postes[annee];
                if (avant > 0 && apres > 0 && avant !== apres) {
                    variations.push({s: s, avant: avant, apres: apres, delta: apres - avant});
                }
            });
            var remplir = function (id, liste) {
                var conteneur = document.getElementById(id);
                conteneur.innerHTML = "";
                if (liste.length === 0) { conteneur.innerHTML = "<p class='text-muted small'>Aucune variation.</p>"; }
                liste.slice(0, 10).forEach(function (v) { conteneur.appendChild(ligne(v.s, v.avant, v.apres)); });
            };
            remplir("listeHausses", variations.filter(function (v) { return v.delta > 0; }).sort(function (a, b) { return b.delta - a.delta; }));
            remplir("listeBaisses", variations.filter(function (v) { return v.delta < 0; }).sort(function (a, b) { return a.delta - b.delta; }));
            surligner();
        }

        (function () {
            var choix = document.getElementById("choixSpecialite");
            choix.innerHTML = "<option value=''>Toutes les spécialités</option>";
            donnees.specialites.forEach(function (s) {
                var option = document.createElement("option");
                option.value = s.code;
                option.textContent = s.libelle;
                choix.appendChild(option);
            });
            var selectAnnee = document.getElementById("choixAnnee");
            donnees.annees.slice(1).forEach(function (a) {
                var option = document.createElement("option");
                option.value = a;
                option.textContent = a;
                selectAnnee.appendChild(option);
            });
            selectAnnee.value = donnees.annees[donnees.annees.length - 1];
            var codeDemande = new URLSearchParams(window.location.search).get("code");
            if (codeDemande && donnees.specialites.some(function (s) { return s.code === codeDemande; })) {
                choix.value = codeDemande;
            }
            choix.addEventListener("change", tracer);
            selectAnnee.addEventListener("change", classer);
            tracer();
            classer();
        })();
    </script>
  </body>
</html>
