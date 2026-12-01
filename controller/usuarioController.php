<?php
session_start();

require_once __DIR__ . '/../model/UsuarioModel.php';

// Instancia o Model passando a conexão $pdo vinda do conexao.php
$usuarioModel = new UsuarioModel($pdo);

// Verifica qual ação o formulário está pedindo (cadastro ou login)
$acao = $_POST['acao'] ?? '';


// CADASTRO
if ($acao === 'cadastrar') {
    $nome           = trim($_POST['nome']);
    $email          = trim($_POST['email']);
    $senha          = $_POST['senha'];
    $confirmarSenha = $_POST['confirmar_senha'];
    
    // MUDANÇA (LGPD): Verifica se o checkbox de privacidade foi marcado
    $aceitouTermos  = isset($_POST['aceite_lgpd']);

    // Validações básicas
    if (!$aceitouTermos) {
        die("Erro: Você precisa aceitar o aviso de privacidade (LGPD) para criar a conta.");
    }
    if ($senha !== $confirmarSenha) {
        die("Erro: As senhas não coincidem.");
    }
    if ($usuarioModel->buscarPorEmail($email)) {
        die("Erro: Este e-mail já está cadastrado.");
    }

    // MUDANÇA (REQUISITO 03 - SEGURANÇA): Criptografa a senha usando Hash (bcrypt/Argon2)
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // Envia para o Model salvar no banco
    if ($usuarioModel->cadastrar($nome, $email, $senhaHash, $aceitouTermos)) {
        // Redireciona para o login com aviso de sucesso
        header("Location: ../views/login.php?cadastro=sucesso");
        exit;
    } else {
        die("Erro ao cadastrar usuário.");
    }
}

// ==========================================
// FLUXO DE LOGIN
// ==========================================
if ($acao === 'login') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    // Busca o usuário no banco pelo e-mail
    $usuario = $usuarioModel->buscarPorEmail($email);

    // MUDANÇA (SEGURANÇA): password_verify compara a senha digitada com o Hash do banco
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        
        // MUDANÇA: Salva os dados essenciais na Sessão (nunca salve a senha na sessão!)
        $_SESSION['id_usuario']  = $usuario['id_usuario'];
        $_SESSION['nome']        = $usuario['nome'];
        $_SESSION['tipo_perfil'] = $usuario['tipo_perfil']; // 'admin' ou 'comum'

        // Redireciona para a página inicial ou de clubes
        header("Location: ../views/clubes.php");
        exit;
    } else {
        // Mensagem genérica por segurança (não revela se o erro foi no e-mail ou na senha)
        header("Location: ../views/login.php?erro=invalido");
        exit;
    }
}
