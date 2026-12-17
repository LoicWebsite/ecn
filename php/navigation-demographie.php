<nav class="container mb-2" aria-label="Données démographiques">
    <div class="d-flex flex-wrap">
        <button class="btn btn-sm mr-2 mb-2 btn-same-width <?php echo $ongletDemographie === 'ages' ? 'btn-secondary' : 'btn-primary'; ?>" <?php if ($ongletDemographie === 'ages') { echo 'disabled'; } else { echo 'onclick="demographie()"'; } ?> title="Affichage de la pyramide des âges des médecins">
            <i class="bi bi-bar-chart-fill" aria-hidden="true"></i>&nbsp; &nbsp; Ages
        </button>
        <button class="btn btn-sm mr-2 mb-2 btn-same-width <?php echo $ongletDemographie === 'densite' ? 'btn-secondary' : 'btn-primary'; ?>" <?php if ($ongletDemographie === 'densite') { echo 'disabled'; } else { echo 'onclick="densite()"'; } ?> title="Affichage de la densité médicale">
            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>&nbsp; &nbsp; Densité
        </button>
        <button class="btn btn-sm mb-2 btn-same-width <?php echo $ongletDemographie === 'effectifs' ? 'btn-secondary' : 'btn-primary'; ?>" <?php if ($ongletDemographie === 'effectifs') { echo 'disabled'; } else { echo 'onclick="effectif()"'; } ?> title="Affichage du nombre de médecins">
            <i class="bi bi-people-fill" aria-hidden="true"></i>&nbsp; &nbsp; Effectifs
        </button>
    </div>
</nav>
