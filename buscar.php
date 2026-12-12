<?php
require 'conexao.php';
header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM livros WHERE titulo LIKE :q ORDER BY titulo");
$stmt->execute([':q' => '%' . $q . '%']);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));