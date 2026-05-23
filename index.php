<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi de Colis</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; background: #f4f4f4; }
        h1 { color: #1a4a3a; text-align: center; }
        nav { text-align: center; margin: 20px 0; }
        nav a { margin: 0 10px; padding: 8px 16px; background: #1a4a3a; color: white; text-decoration: none; border-radius: 4px; }
        nav a:hover { background: #2d6e56; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        th { background: #1a4a3a; color: white; padding: 12px; }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; text-align: center; }
        tr:last-child td { border-bottom: none; }
        .statut { padding: 4px 10px; border-radius: 12px; font-size: 13px; font-weight: bold; }
        .en-attente { background: #fff3cd; color: #856404; }
        .en-cours   { background: #cce5ff; color: #004085; }
        .livre      { background: #d4edda; color: #155724; }
    </style>
</head>
<body>

<h1>📦 Suivi de Colis</h1>

<nav>
    <a href="index.php">📋 Liste</a>
    <a href="ajouter.php">➕ Ajouter</a>
    <a href="recherche.php">🔍 Recherche</a>
</nav>

<?php
$colis = json_decode(file_get_contents("colis.json"), true);

if (empty($colis)) {
    echo "<p style='text-align:center; color:gray;'>Aucun colis enregistré.</p>";
} else {
    echo "<table>
        <tr>
            <th>N° Suivi</th><th>Client</th><th>Téléphone</th><th>Description</th><th>Statut</th>
        </tr>";

    foreach ($colis as $c) {
        if ($c['statut'] == "En attente") $classe = "en-attente";
        elseif ($c['statut'] == "En cours") $classe = "en-cours";
        else $classe = "livre";

        echo "<tr>
            <td>{$c['numero']}</td>
            <td>{$c['nom']}</td>
            <td>{$c['telephone']}</td>
            <td>{$c['description']}</td>
            <td><span class='statut $classe'>{$c['statut']}</span></td>
        </tr>";
    }
    echo "</table>";
}
?>

</body>
</html>