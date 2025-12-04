<?php include 'db.php'; ?>

<h2>Recherche vulnérable (UNION)</h2>

<form method="GET">
    Search: <input name="search">
    <button>Go</button>
</form>

<?php
if(isset($_GET['search'])){
    $s = $_GET['search'];

    $sql = "SELECT username, email FROM users WHERE username LIKE '%$s%'";
    echo "<p><b>Requête exécutée :</b> $sql</p>";

    $rows = $pdo->query($sql);

    foreach($rows as $r){
        echo "<p>$r[username] — $r[email]</p>";
    }
}
?>
