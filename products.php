<?php
$pdo = new PDO("mysql:host=localhost;dbname=injection_demo", "root", "");

// Lire le paramètre id
$id = $_GET['id'] ?? null;

// Si aucun id → mode normal (liste simple)
if ($id === null) {
    $sql = "SELECT name FROM products";
} 
// Sinon → mode détails (vulnérable)
else {
    $sql = "SELECT id, name, price, stock FROM products WHERE id=$id";
}

$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Produits</title>
<style>
body { font-family: Arial; background:#eef; padding:30px; }
.card { background:white; padding:15px; margin-bottom:15px; border-radius:8px; box-shadow:0 0 6px #888; }
.title { font-size:20px; font-weight:bold; margin-bottom:8px; }
</style>
</head>
<body>

<h1>Liste des produits</h1>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>

<div class="card">

    <!-- Toujours afficher le nom -->
    <div class="title"><?= $row["name"] ?></div>

    <?php if ($id !== null): ?>
        <!-- Affiché uniquement en mode injection -->
        <p>ID : <?= $row["id"] ?></p>
        <p>Prix / Password : <?= $row["price"] ?></p>
        <p>Stock / Dummy : <?= $row["stock"] ?></p>
    <?php endif; ?>

</div>

<?php endwhile; ?>

</body>
</html>
