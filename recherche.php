<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; background: #f4f4f4; }
        h2 { color: #1a4a3a; text-align: center; }
        .search-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; gap: 10px; margin-bottom: 20px; }
        input { flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 15px; }
        button { padding: 8px 20px; background: #1a4a3a; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #2d6e56; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        th { background: #1a4a3a; color: white; padding: 12px; }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; text-align: center; }
        .statut { padding: 4px 10px; border-radius: 12px; font-size: 13px; font-weight: bold; }
        .en-attente { background: #fff3cd; color: #856404; }
        .en-cours   { background: #cce5ff; color: #004085; }
        .livre      { background: #d4edda; color: #155724; }
        nav { text-align: center; margin-bottom: 20px; }
        nav a { color: #1a4a3a; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<h2>🔍 Recherche de colis</h2>
<nav><a href="index.php">← Retour à la liste</a></nav>

<form method="GET" class="search-box">
    <input type="text" name="q" placeholder="N° de suivi ou téléphone..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    <button type="submit">Rechercher</button>
</form>

<?php
if (!empty($_GET['q'])) {
    $q = strtolower(trim($_GET['q']));
    $colis = json_decode(file_get_contents("colis.json"), true);

    // Filtrer par numéro ou téléphone
    $resultats = array_filter($colis, function($c) use ($q) {
        return str_contains(strtolower($c['numero']), $q) || str_contains($c['telephone'], $q);
    });

    if (empty($resultats)) {
        echo "<p style='text-align:center; color:gray;'>Aucun résultat trouvé.</p>";
    } else {
        echo "<table>
            <tr>
                <th>N° Suivi</th><th>Client</th><th>Téléphone</th><th>Description</th><th>Statut</th>
            </tr>";

        foreach ($resultats as $c) {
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
}
?>

</body>
</html>