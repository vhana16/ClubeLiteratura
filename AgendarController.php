<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../model/Agendar.php';

$agendarModel = new Agendar($pdo);
$input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$acao  = $_GET['action'] ?? $input['acao'] ?? 'listar';
$uid   = $_SESSION['id_usuario'] ?? $_SESSION['user_id'] ?? null;

if ($acao === 'listar') {
    $idClube = (int)($_GET['id_clube'] ?? 0);
    // Verifica se o usuário logado é admin deste clube para liberar o formulário na tela
    $ehAdmin = false;
    if ($uid && $idClube > 0) {
        $stmt = $pdo->prepare("SELECT id_clubes FROM clubes WHERE id_clubes = ? AND id_admin = ?");
        $stmt->execute([$idClube, $uid]);
        $ehAdmin = (bool)$stmt->fetch();
    }
    echo json_encode(['ehAdmin' => $ehAdmin, 'reunioes' => $agendarModel->listarPorClube($idClube)]);
    exit;
}

if ($acao === 'criar') {
    if (!$uid) {
        http_response_code(401);
        echo json_encode(['error' => 'Faça login para agendar reuniões.']);
        exit;
    }

    $idClube   = (int)($input['id_clube'] ?? 0);
    $titulo    = trim($input['titulo'] ?? '');
    $capitulos = trim($input['capitulos'] ?? '');
    $data      = $input['data_encontro'] ?? '';
    $horario   = $input['horario'] ?? '';
    $descricao = trim($input['descricao'] ?? '');

    // RN01: Apenas o administrador do clube pode marcar reuniões
    $check = $pdo->prepare("SELECT id_clubes FROM clubes WHERE id_clubes = ? AND id_admin = ?");
    $check->execute([$idClube, $uid]);
    if (!$check->fetch()) {
        http_response_code(403);
        echo json_encode(['error' => 'RN01: Somente o administrador do clube pode agendar reuniões.']);
        exit;
    }

    $agendarModel->criar($idClube, $titulo, $capitulos, $data, $horario, $descricao);
    echo json_encode(['ok' => true]);
    exit;
}
