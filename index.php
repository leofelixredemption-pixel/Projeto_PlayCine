<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro</title>
  <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
  <header>
    <img src="IMG/Logo.png" alt="Logo">
  </header>

  <main>
    <form id="form" action="PHP/cadastrar.php" method="POST">
      <label for="nome">Nome completo</label>
      <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>

      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

      <label for="senha">Senha</label>
      <div class="campo-senha">
        <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
        <button type="button" id="toggle-senha" aria-label="Mostrar ou ocultar senha">
          <svg id="icone-olho" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
        </button>
      </div>

      <label for="cpf">CPF</label>
      <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" inputmode="numeric" required>

      <label for="telefone">Telefone</label>
      <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" inputmode="numeric" required>

      <input type="submit" value="Cadastrar">

      <p id="mensagem-sucesso" style="display: none;"></p>
      <a href="login.html" style="text-decoration: none; color: white; " >Você já tem Conta ?</a>
    </form>
  </main>

  <footer>
    <p>Central de Ajuda</p>
    <p id="p">Todos os direitos reservados</p>
  </footer>

  <script src="Javascript/script.js"></script>
</body>
</html>