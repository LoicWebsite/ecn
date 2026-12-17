<?php
	/*
	 * Bloc repliable « Évolution » d'une spécialité (postes depuis 2020, rang du dernier depuis l'EDN).
	 * Attend $db, $CodeSpecialite et optionnellement $rang (rang saisi par l'utilisateur).
	 * Chart.js n'est chargé qu'à la première ouverture du bloc.
	 */
	$evolution = getEvolutionSpecialite($db, $CodeSpecialite);

	$postesParAnnee = [];
	$dernierParAnnee = [];
	foreach ($evolution as $ligne) {
		if ($ligne['postes'] !== null && $ligne['postes'] > 0) {
			$postesParAnnee[$ligne['annee']] = $ligne['postes'];
		}
		if ($ligne['dernier'] !== null && $ligne['annee'] >= ANNEE_PREMIER_EDN) {
			$dernierParAnnee[$ligne['annee']] = $ligne['dernier'];
		}
	}

	if (count($postesParAnnee) >= 2) {
		$anneesPostes = array_keys($postesParAnnee);
		$derniereAnnee = end($anneesPostes);
		$anneePrecedente = $derniereAnnee - 1;
		$resumeEvolution = "";
		if (isset($postesParAnnee[$anneePrecedente])) {
			$variation = $postesParAnnee[$derniereAnnee] - $postesParAnnee[$anneePrecedente];
			$pourcentage = round(100 * $variation / $postesParAnnee[$anneePrecedente]);
			$signe = ($variation > 0) ? "+" : "";
			$resumeEvolution = $postesParAnnee[$derniereAnnee] . " postes en " . $derniereAnnee . " (" . $signe . $variation . ", " . $signe . $pourcentage . " % vs " . $anneePrecedente . ")";
		}
		$donneesEvolution = [
			'postes' => ['annees' => array_map('strval', array_keys($postesParAnnee)), 'valeurs' => array_values($postesParAnnee)],
			'dernier' => ['annees' => array_map('strval', array_keys($dernierParAnnee)), 'valeurs' => array_values($dernierParAnnee)],
			'rang' => (isset($rang) && is_numeric($rang) && $rang > 0) ? intval($rang) : null
		];
?>
<div class="border rounded mb-4" id="evolution-specialite" style="max-width:760px; margin:auto;">
	<button class="btn btn-light btn-block text-left d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#evolution-contenu" aria-expanded="false" aria-controls="evolution-contenu">
		<span><i class="bi bi-graph-up" aria-hidden="true"></i> &nbsp;Évolution des postes et des rangs</span>
		<i class="bi bi-chevron-down" id="evolution-chevron" aria-hidden="true"></i>
	</button>
	<div class="collapse" id="evolution-contenu">
		<div class="p-3 border-top">
		<?php if ($resumeEvolution !== "") { echo "<p class='text-center font-weight-bold mb-3'>" . escapeHtml($resumeEvolution) . "</p>"; } ?>
		<h3 class="h6 text-center">Nombre de postes (hors CESP)</h3>
		<div style="position:relative; height:220px;"><canvas id="graphiquePostes"></canvas></div>
		<?php if (count($dernierParAnnee) > 0) { ?>
		<h3 class="h6 text-center mt-4">Rang du dernier admis (depuis l'EDN)</h3>
		<div style="position:relative; height:<?php echo 70 + 50 * count($dernierParAnnee); ?>px;"><canvas id="graphiqueRang"></canvas></div>
		<p class="text-center small mt-2 mb-1"><?php echo ($donneesEvolution['rang'] !== null) ? "<span style='color:#8fc19a;'>&#9632;</span> votre rang suffit &nbsp; <span style='color:#d99a94;'>&#9632;</span> votre rang ne suffit pas &nbsp; (trait pointillé : votre rang)" : "Une barre plus longue signifie une spécialité moins sélective."; ?></p>
		<p class="text-center text-muted small mb-0">Depuis 2024 le rang est propre à chaque groupe de spécialités. Avant 2024, le classement ECN était national : il n'est pas comparable et n'est pas affiché.</p>
		<?php } ?>
		</div>
	</div>
</div>
<script>
	document.addEventListener("DOMContentLoaded", function () {
		var donnees = <?php echo json_encode($donneesEvolution, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
		var initialise = false;

		function tracer() {
			var options = {
				responsive: true,
				maintainAspectRatio: false,
				plugins: {legend: {display: false}},
				scales: {y: {beginAtZero: false}}
			};
			new Chart(document.getElementById("graphiquePostes"), {
				type: "bar",
				data: {labels: donnees.postes.annees, datasets: [{label: "Postes", data: donnees.postes.valeurs, backgroundColor: "#8fa9c9"}]},
				options: Object.assign({}, options, {layout: {padding: {top: 22}}, scales: {y: {beginAtZero: true}}}),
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
							ctx.fillText(donnees.postes.valeurs[i], barre.x, barre.y - 4);
						});
						ctx.restore();
					}
				}]
			});
			var canvasRang = document.getElementById("graphiqueRang");
			if (canvasRang) {
				var rang = donnees.rang;
				var couleurs = donnees.dernier.valeurs.map(function (v) {
					return rang === null ? "#9bb5a8" : (rang <= v ? "#8fc19a" : "#d99a94");
				});
				var decorations = {
					id: "decorations",
					afterDatasetsDraw: function (chart) {
						var ctx = chart.ctx, x = chart.scales.x, y = chart.scales.y;
						ctx.save();
						chart.getDatasetMeta(0).data.forEach(function (barre, i) {
							ctx.fillStyle = "#212529";
							ctx.font = "bold 13px sans-serif";
							ctx.textBaseline = "middle";
							ctx.fillText(donnees.dernier.valeurs[i].toLocaleString("fr-FR"), barre.x + 6, barre.y);
						});
						if (rang !== null && rang >= x.min && rang <= x.max) {
							ctx.strokeStyle = "#212529";
							ctx.lineWidth = 2;
							ctx.setLineDash([6, 4]);
							ctx.beginPath();
							ctx.moveTo(x.getPixelForValue(rang), y.top);
							ctx.lineTo(x.getPixelForValue(rang), y.bottom);
							ctx.stroke();
						}
						ctx.restore();
					}
				};
				var maxRang = Math.max.apply(null, donnees.dernier.valeurs.concat(rang === null ? [] : [rang]));
				new Chart(canvasRang, {
					type: "bar",
					data: {labels: donnees.dernier.annees, datasets: [{data: donnees.dernier.valeurs, backgroundColor: couleurs, barPercentage: 0.7}]},
					options: {
						indexAxis: "y",
						responsive: true,
						maintainAspectRatio: false,
						layout: {padding: {right: 50}},
						plugins: {legend: {display: false}},
						scales: {x: {min: 0, max: Math.ceil(maxRang * 1.08 / 500) * 500, title: {display: true, text: "Rang du dernier admis"}}}
					},
					plugins: [decorations]
				});
			}
		}

		$("#evolution-contenu").on("show.bs.collapse hide.bs.collapse", function (e) {
			$("#evolution-chevron").toggleClass("bi-chevron-down", e.type === "hide").toggleClass("bi-chevron-up", e.type === "show");
		}).on("shown.bs.collapse", function () {
			if (initialise) { return; }
			initialise = true;
			if (window.Chart) { tracer(); return; }
			var script = document.createElement("script");
			script.src = "https://cdn.jsdelivr.net/npm/chart.js";
			script.onload = tracer;
			document.head.appendChild(script);
		});
	});
</script>
<?php
	}
?>
