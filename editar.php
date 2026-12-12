<?php
require 'conexao.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE livros
            SET titulo = :titulo, autor = :autor, genero = :genero,
                preco = :preco, quantidade = :quantidade
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':titulo' => trim($_POST['titulo']),
        ':autor' => trim($_POST['autor']),
        ':genero' => trim($_POST['genero']),
        ':preco' => $_POST['preco'],
        ':quantidade' => $_POST['quantidade'],
        ':id' => $id
    ]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM livros WHERE id = :id");
$stmt->execute([':id' => $id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die('Livro não encontrado.');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Livro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar Livro</h1>
    <form method="POST">
        <label>Título:</label><br>
        <input type="text" name="titulo" value="<?= htmlspecialchars($livro['titulo']) ?>" required><br><br>
        <label>Autor:</label><br>
        <input type="text" name="autor" value="<?= htmlspecialchars($livro['autor']) ?>" required><br><br>
        <label>Gênero:</label><br>
        <input type="text" name="genero" value="<?= htmlspecialchars($livro['genero']) ?>"><br><br>
        <label>Preço:</label><br>
        <input type="number" name="preco" step="0.01" min="0" value="<?= $livro['preco'] ?>" required><br><br>
        <label>Quantidade:</label><br>
        <input type="number" name="quantidade" min="0" value="<?= $livro['quantidade'] ?>" required><br><br>
        <button type="submit">Salvar alterações</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>