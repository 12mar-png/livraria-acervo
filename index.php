<?php
require 'conexao.php';

$stmt = $pdo->query("SELECT * FROM livros ORDER BY titulo");
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC);
$resumo = $pdo->query("SELECT COUNT(*) AS total_titulos,
                              COALESCE(SUM(quantidade), 0) AS total_exemplares,
                              COALESCE(SUM(preco * quantidade), 0) AS valor_total
                       FROM livros")->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acervo da Livraria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Acervo da Livraria</h1>
    <p><a href="cadastrar.php">+ Cadastrar novo livro</a></p>
    <div style="display:flex; gap:16px; flex-wrap:wrap; margin-bottom:16px;">
    <div style="border:1px solid #999; padding:12px;">
        <strong>Títulos cadastrados</strong><br>
        <?= $resumo['total_titulos'] ?>
    </div>
    <div style="border:1px solid #999; padding:12px;">
        <strong>Exemplares em estoque</strong><br>
        <?= $resumo['total_exemplares'] ?>
    </div>
    <div style="border:1px solid #999; padding:12px;">
        <strong>Valor total do acervo</strong><br>
        R$ <?= number_format($resumo['valor_total'], 2, ',', '.') ?>
    </div>
</div>

    <input type="text" id="busca" placeholder="Pesquisar por título...">
    <br><br>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Gênero</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="corpo-tabela">
            <?php foreach ($livros as $livro): ?>
            <tr>
                <td><?= $livro['id'] ?></td>
                <td><?= htmlspecialchars($livro['titulo']) ?></td>
                <td><?= htmlspecialchars($livro['autor']) ?></td>
                <td><?= htmlspecialchars($livro['genero']) ?></td>
                <td>R$ <?= number_format($livro['preco'], 2, ',', '.') ?></td>
                <td><?= $livro['quantidade'] ?></td>
                <td><a href="editar.php?id=<?= $livro['id'] ?>">Editar</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        const campoBusca = document.getElementById('busca');
        const corpo = document.getElementById('corpo-tabela');

        function escapar(texto) {
            const div = document.createElement('div');
            div.textContent = texto ?? '';
            return div.innerHTML;
        }

        async function buscar() {
            const resposta = await fetch('buscar.php?q=' + encodeURIComponent(campoBusca.value));
            const livros = await resposta.json();

            if (livros.length === 0) {
                corpo.innerHTML = '<tr><td colspan="7">Nenhum livro encontrado.</td></tr>';
                return;
            }

            corpo.innerHTML = livros.map(l => `
                <tr>
                    <td>${l.id}</td>
                    <td>${escapar(l.titulo)}</td>
                    <td>${escapar(l.autor)}</td>
                    <td>${escapar(l.genero)}</td>
                    <td>${Number(l.preco).toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'})}</td>
                    <td>${l.quantidade}</td>
                    <td><a href="editar.php?id=${l.id}">Editar</a></td>
                </tr>
            `).join('');
        }

        campoBusca.addEventListener('input', buscar);
    </script>
</body>
</html>