<?php
$echapperEntete = static function ($valeur) {
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$filPage = $filPage ?? [];
if (!isset($retourPage)) {
    $retourPage = ['libelle' => "Accueil", 'href' => "choix-specialite-chu-celine-ecn.php"];
    foreach (array_reverse($filPage) as $etapeRetour) {
        if (isset($etapeRetour['href']) || isset($etapeRetour['action'])) {
            $retourPage = $etapeRetour;
            break;
        }
    }
}
?>
<header class="container entete-page">
    <h1 class="h3 text-center"><?php echo $echapperEntete($titrePage); ?></h1>
    <nav id="chemin" aria-label="Fil d'Ariane" class="d-none d-md-block">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="choix-specialite-chu-celine-ecn.php" aria-label="Accueil"><i class="bi bi-house-door-fill" aria-hidden="true"></i></a></li>
            <?php foreach ($filPage as $etape) { ?>
            <li class="breadcrumb-item"><?php if (isset($etape['href']) || isset($etape['action'])) { ?><a href="<?php echo $echapperEntete($etape['href'] ?? '#'); ?>"<?php if (isset($etape['action'])) { ?> onclick="<?php echo $echapperEntete($etape['action']); ?>; return false;"<?php } ?>><?php echo $echapperEntete($etape['libelle']); ?></a><?php } else { echo $echapperEntete($etape['libelle']); } ?></li>
            <?php } ?>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $echapperEntete($etapePage ?? $titrePage); ?></li>
        </ol>
    </nav>
    <nav aria-label="Retour" class="d-md-none mb-3">
        <a href="<?php echo $echapperEntete($retourPage['href'] ?? '#'); ?>"<?php if (isset($retourPage['action'])) { ?> onclick="<?php echo $echapperEntete($retourPage['action']); ?>; return false;"<?php } ?>>&larr; <?php echo $echapperEntete($retourPage['libelle']); ?></a>
    </nav>
</header>
