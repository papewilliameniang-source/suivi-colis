<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un colis</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; background: #f4f4f4; }
        h2 { color: #1a4a3a; text-align: center; }
        form { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; margin-top: 20px; padding: 10px; background: #1a4a3a; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; }
        button:hover { background: #2d6e56; }
        .succes { color: green; text-align: center; font-weight: bold; margin-bottom: 10px; }
        nav { text-align: center; margin-bottom: 20px; }
        nav a { color: #1a4a3a; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<h2>➕ Ajouter un colis</h2>
<nav><a href="index.php">← Retour à la liste</a></nav>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupérer les données
    $nouveau = [
        "numero"      => htmlspecialchars($_POST["numero"]),
        "nom"         => htmlspecialchars($_POST["nom"]),
        "telephone"   => htmlspecialchars($_POST["telephone"]),
        "description" => htmlspecialchars($_POST["description"]),
        "statut"      => htmlspecialchars($_POST["statut"])
    ];

    // Lire le JSON existant
    $colis = json_decode(file_get_contents("colis.json"), true);

    // Ajouter le nouveau colis
    $colis[] = $nouveau;

    // Sauvegarder dans le JSON
    file_put_contents("colis.json", json_encode($colis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    echo "<p class='succes'>✅ Colis ajouté avec succès !</p>";
}
?>

<form method="POST">
    <label>Numéro de suivi :</label>
    <input type="text" name="numero" placeholder="Ex: FR123456789" required>

    <label>Nom du client :</label>
    <input type="text" name="nom" placeholder="Ex: Jean Dupont" required>

    <label>Téléphone :</label>
    <input type="tel" name="telephone" placeholder="Ex: 0612345678" required>

    <label>Description :</label>
    <textarea name="description" rows="3" placeholder="Ex: Carton fragile"></textarea>

    <label>Statut :</label>
    <select name="statut" required>
        <option value="">-- Choisir --</option>
        <option value="En attente">En attente</option>
        <option value="En cours">En cours</option>
        <option value="Livré">Livré</option>
    </select>

    <button type="submit">Ajouter</button>
</form>

</body>
</html>