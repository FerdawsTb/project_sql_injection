<?php include 'db.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>SQLi Demo</title>
  <link rel="stylesheet" href="css.css">
</head>
<body>
<div class="container">
  <div class="header">
    <h1>SQL Injection Demo</h1>
    <div class="badge">VULN APP</div>
  </div>
  <p>Pages : <a href="login.php">Login</a> | <a href="products.php">Produits</a> | <a href="search.php">Search</a> | <a href="logs.php">Logs</a></p>
  <p>Utilise les pages pour tester : <b>payloads dans champs, URL, cookies, headers</b></p>
</div>
</body>
</html>
