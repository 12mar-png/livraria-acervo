<?php
require 'conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "INSERT INTO livros (titulo, autor, genero, preco, quantidade)
            VALUES (:titulo, :autor, :genero, :preco, :quantidade)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titulo' => trim($_POST['titulo']),
        ':autor' => trim($_POST['autor']),
        ':genero' => trim($_POST['genero']),
        ':preco' => $_POST['preco'],
        ':quantidade' => $_POST['quantidade']
    ]);
    $mensagem = 'Livro cadastrado com sucesso!';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastrar Livro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Cadastrar Livro</h1>
    <?php if ($mensagem): ?>
        <p><?= $mensagem ?></p>
    <?php endif; ?>
    <form method="POST">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>
        <label>Autor:</label><br>
        <input type="text" name="autor" required><br><br>
        <label>Gênero:</label><br>
        <input type="text" name="genero"><br><br>
        <label>Preço:</label><br>
        <input type="number" name="preco" step="0.01" min="0" required><br><br>
        <label>Quantidade:</label><br>
        <input type="number" name="quantidade" min="0" required><br><br>
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>