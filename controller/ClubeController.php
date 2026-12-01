<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../model/ClubeModel.php';

$clubeModel = new ClubeModel($pdo);

// Lê tanto formulário normal ($_POST) quanto JSON vindo do fetch (app.js)
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$acao  = $_GET['action'] ?? $input['acao'] ?? '';

// Verifica se o usuário está logado (aceita tanto id_usuario quanto user_id do api.php)
$idUsuario = $_SESSION['id_usuario'] ?? $_SESSION['user_id'] ?? null;

if ($acao === 'listar') {
    echo json_encode(['ok' => true, 'clubs' => $clubeModel->listarTodos()]);
    exit;
}

if ($acao === 'club-create' || $acao === 'criar') {
    if (!$idUsuario) {
        http_response_code(401);
        echo json_encode(['error' => 'Faça login para criar um clube.']);
        exit;
    }

    $nome         = trim($input['name'] ?? $input['nome_clube'] ?? '');
    $tema         = trim($input['theme'] ?? $input['tema'] ?? 'Literatura geral');
    $descricao    = trim($input['description'] ?? $input['descricao'] ?? '');
    $visibilidade = trim($input['visibility'] ?? $input['visibilidade'] ?? 'aberto');
    $ritmo        = trim($input['pace'] ?? $input['ritmo'] ?? 'mensal');

    if (strlen($nome) < 3) {
        http_response_code(422);
        echo json_encode(['error' => 'O nome do clube precisa ter pelo menos 3 caracteres.']);
        exit;
    }

    $idNovoClube = $clubeModel->criar($nome, $tema, $descricao, $visibilidade, $ritmo, $idUsuario);
    echo json_encode(['ok' => true, 'id' => $idNovoClube]);
    exit;
}

if ($acao === 'club-join' || $acao === 'entrar') {
    if (!$idUsuario) {
        http_response_code(401);
        echo json_encode(['error' => 'Entre na sua conta para participar.']);
        exit;
    }

    $idClube = $input['id'] ?? $input['id_clube'] ?? 0;
    $clubeModel->entrarNoClube($idClube, $idUsuario);
    echo json_encode(['ok' => true]);
    exit;
}
