<?php
/**
 * Affiche uniquement des informations techniques non sensibles.
 */
$information = [
    'Application' => 'Docker TP PHP',
    'Version PHP' => PHP_VERSION,
    'Famille du système' => PHP_OS_FAMILY,
    'Interface serveur' => PHP_SAPI,
    'Fuseau horaire' => date_default_timezone_get(),
    'Date et heure' => date('d/m/Y H:i:s'),
    "Developpeur" => "Luzvander EMILCAR",
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informations de l'application</title>
</head>
<body>
    <h1>Informations de l'application</h1>
    <dl>
        <?php foreach ($information as $label => $value): ?>
            <dt><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></dt>
            <dd><?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?></dd>
        <?php endforeach; ?>
    </dl>
</body>
</html>
