<?php
session_start();

if (!isset($_SESSION['dados_pais'])) {
    header("Location: index.php");
    exit;
}

$pais = $_SESSION['dados_pais'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Informações sobre <?= htmlspecialchars($pais['nome']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Informações sobre: <?= htmlspecialchars($pais['nome']) ?></h2>
        <p><strong>Capital:</strong> <?= htmlspecialchars($pais['capital']) ?></p>
        <p><strong>População:</strong> <?= $pais['populacao'] ?> habitantes</p>
        <p><strong>Região:</strong> <?= htmlspecialchars($pais['regiao']) ?> (<?= htmlspecialchars($pais['subregiao']) ?>)</p>
        <p><strong>Moedas:</strong> <?= htmlspecialchars($pais['moedas']) ?></p>
        <img src="<?= htmlspecialchars($pais['bandeira']) ?>" alt="Bandeira de <?= htmlspecialchars($pais['nome']) ?>">
        <br>
        <a href="index.php">Nova busca</a>
    </div>
    <script src="script.js"></script>
</body>
</html>
