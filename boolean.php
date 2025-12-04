<?php include 'db.php'; ?>

<h2>Profil vulnérable (Boolean)</h2>

<form method="GET">
    ID utilisateur: <input name="id">
    <button>Voir</button>
</form>

<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM users WHERE id='$id'";
    echo "<p><b>Requête exécutée :</b> $sql</p>";

    $rows = $pdo->query($sql);

    if($rows->rowCount() > 0){
        echo "<h3 style='color:green;'>Utilisateur trouvé !</h3>";
    } else {
        echo "<h3 style='color:red;'>Aucun utilisateur</h3>";
    }
}
?>
