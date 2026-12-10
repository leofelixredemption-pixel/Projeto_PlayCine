<?php
require __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método não permitido.');
}

$nome     = trim($_POST['nome'] ?? '');
$email    = trim($_POST['email'] ?? '');
$cpf      = trim($_POST['cpf'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$senha    = $_POST['senha'] ?? '';

if (
    $nome === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $cpf === '' ||
    $telefone === '' ||
    strlen($senha) < 6
) {
    http_response_code(400);
    exit('Preencha todos os campos corretamente (senha com pelo menos 6 caracteres).');
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $sql = 'INSERT INTO usuarios (Nome, Email, CPF, Telefone, Senha)
            VALUES (:nome, :email, :cpf, :telefone, :senha)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'     => $nome,
        ':email'    => $email,
        ':cpf'      => $cpf,
        ':telefone' => $telefone,
        ':senha'    => $senhaHash,
    ]);

    echo 'Cadastro realizado com sucesso!';
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        http_response_code(409);
        exit('Este e-mail ou CPF já está cadastrado.');
    }

    error_log($e->getMessage());
    http_response_code(500);
    exit('Erro ao cadastrar usuário.');
}