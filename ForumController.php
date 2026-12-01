<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../model/ForumModel.php';

$forumModel = new ForumModel($pdo);
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$acao = $_GET['action'] ?? $input['acao'] ?? 'listar';
$idUsuario = $_SESSION['id_usuario'] ?? $_SESSION['user_id'] ?? null;

if ($acao === 'listar') {
    echo json_encode($forumModel->listarTopicos());
    exit;
}

if ($acao === 'criar') {
    if (!$idUsuario) {
        http_response_code(401);
        echo json_encode(['error' => 'Você precisa estar logado para publicar no fórum.']);
        exit;
    }

    $titulo   = trim($input['titulo'] ?? '');
    $mensagem = trim($input['mensagem'] ?? '');

    // REGRA DE NEGÓCIO RN02: Bloqueio de spoilers por capítulo
    if (stripos($titulo, 'capítulo') === false && stripos($titulo, 'capitulo') === false && stripos($titulo, 'cap') === false) {
        http_response_code(422);
        echo json_encode(['error' => 'RN02: Indique os capítulos no título (ex: Capítulos 1-3) para evitar spoilers.']);
        exit;
    }

    $forumModel->criarTopico($idUsuario, $titulo, $mensagem);
    echo json_encode(['ok' => true]);
    exit;
}

if ($acao === 'responder') {
    if (!$idUsuario) {
        http_response_code(401);
        echo json_encode(['error' => 'Faça login para responder.']);
        exit;
    }

    $idTopico = $input['id_topico'] ?? 0;
    $mensagem = trim($input['mensagem'] ?? '');

    $forumModel->responderTopico($idTopico, $idUsuario, $mensagem);
    echo json_encode(['ok' => true]);
    exit;
}
