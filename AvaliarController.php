<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../model/AvaliarModel.php';

$avaliarModel = new Avaliar($pdo);
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$acao  = $_GET['action'] ?? $input['acao'] ?? 'listar';

// Descobre o ID do livro (seja pelo ID ou pelo Título vindo do HTML)
$idLivro = (int)($_GET['id_livro'] ?? $input['id_livro'] ?? 0);
$titulo  = trim($_GET['titulo'] ?? $input['titulo'] ?? '');
$autor   = trim($input['autor'] ?? 'Autor desconhecido');

if ($idLivro <= 0 && $titulo !== '') {
    $idLivro = $avaliarModel->obterOuCriarLivroPorTitulo($titulo, $autor);
}

// LISTAR AVALIAÇÕES E MÉDIA DO LIVRO
if ($acao === 'listar') {
    echo json_encode([
        'media'      => $avaliarModel->calcularMedia($idLivro),
        'avaliacoes' => $avaliarModel->listarPorLivro($idLivro)
    ]);
    exit;
}

// SALVAR NOVA AVALIAÇÃO (RF07 + RN03)
if ($acao === 'avaliar') {
    $idUsuario = $_SESSION['id_usuario'] ?? $_SESSION['user_id'] ?? null;
    if (!$idUsuario) {
        http_response_code(401);
        echo json_encode(['error' => 'Faça login na sua conta para avaliar este livro.']);
        exit;
    }

    $nota    = (int)($input['nota'] ?? 0);
    $resenha = trim($input['resenha'] ?? '');

    // RN03: Limite de nota na avaliação (1 a 5 estrelas)
    if ($nota < 1 || $nota > 5) {
        http_response_code(422);
        echo json_encode(['error' => 'Escolha uma nota de 1 a 5 estrelas antes de enviar.']);
        exit;
    }

    if ($resenha === '') {
        http_response_code(422);
        echo json_encode(['error' => 'Escreva uma breve resenha sobre o livro.']);
        exit;
    }

    $avaliarModel->salvar($idUsuario, $idLivro, $nota, $resenha);
    echo json_encode(['ok' => true]);
    exit;
}
