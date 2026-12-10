<?php
require __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
    http_response_code(400);
    exit('Informe um e-mail e uma senha válidos.');
}

try {
    $stmt = $pdo->prepare(
        'SELECT Nome, Email, Senha FROM usuarios WHERE Email = :email LIMIT 1'
    );
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch();

    $senhaValida = $usuario && password_verify($senha, $usuario['Senha']);
    $senhaLegada = $usuario && !$senhaValida && hash_equals((string) $usuario['Senha'], $senha);

    if (!$senhaValida && !$senhaLegada) {
        http_response_code(401);
        exit('E-mail ou senha inválidos.');
    }

    if ($senhaLegada) {
        $stmt = $pdo->prepare('UPDATE usuarios SET Senha = :senha WHERE Email = :email');
        $stmt->execute([
            ':senha' => password_hash($senha, PASSWORD_DEFAULT),
            ':email' => $usuario['Email'],
        ]);
    }

    session_start();
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'nome' => $usuario['Nome'],
        'email' => $usuario['Email'],
    ];

    echo 'Login realizado com sucesso!';
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Erro ao realizar login.');
}
