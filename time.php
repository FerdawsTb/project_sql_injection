<?php include 'db.php'; ?>

<h2>Test vulnérable (Time-Based)</h2>

<form method="GET">
    ID: <input name="id">
    <button>Tester</button>
</form>

<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM users WHERE id='$id'";
    echo "<p><b>Requête exécutée :</b> $sql</p>";

    $pdo->query($sql);

    echo "<h3>Requête terminée</h3>";
}
?>
