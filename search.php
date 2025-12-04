<?php
$mysqli = new mysqli("localhost", "root", "", "injection_demo");

$q = $_GET['q'] ?? "";

?>
<h2>Search (Vulnérable)</h2>

<form method="GET">
    Terme : <input name="q">
    <button>Go</button>
</form>
<?php

if ($q === "") exit;

$query = "SELECT id,name,price FROM products WHERE name LIKE '%$q%'";

// enlever le ' final en cas de commentaires SQL
if (str_contains($q, "--")) {
    $query = "SELECT id,name,price FROM products WHERE name LIKE '%$q";
}

echo "<p><b>Requête exécutée : </b>$query</p>";

$result = $mysqli->query($query);

if (!$result) {
    echo "<p style='color:red;'>Erreur SQL : ".$mysqli->error."</p>";
    exit;
}

echo "<table border='1'>
<tr><th>ID</th><th>Nom</th><th>Prix</th></tr>";

while ($r = $result->fetch_assoc()) {
    echo "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['price']}</td></tr>";
}
echo "</table>";
?>
