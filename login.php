<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login (Vulnérable)</title>
    <style>
        body { font-family: Arial; background:#f0f0f0; padding:40px; }
        .card { width:300px; margin:auto; padding:20px; background:white; box-shadow: 0 0 10px #aaa; }
        input,button { width:100%; padding:10px; margin-top:10px; }
    </style>
</head>
<body>

<div class="card">
<h2>Login</h2>

<form method="POST">
    <input name="username" placeholder="Username">
    <input name="password" placeholder="Password" type="password">
    <button>Login</button>
</form>

<?php
if ($_POST) {
    $u = $_POST["username"];
    $p = $_POST["password"];

    // ⚠️ Vulnérable !
    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";

    echo "<p><b>Requête exécutée :</b> $sql</p>";

    $res = $pdo->query($sql)->fetch();

    if ($res) {
        header("Location: products.php?id=1");
        exit;
    } else {
        echo "<p style='color:red;'>Login échoué</p>";
    }
}
?>

</div>
</body>
</html>
