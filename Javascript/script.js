const formLogin = document.getElementById("login-form");
const formCadastro = document.getElementById("form");
const cpf = document.getElementById("cpf");
const telefone = document.getElementById("telefone");
const senha = document.getElementById("senha");
const toggleSenha = document.getElementById("toggle-senha");
const iconeOlho = document.getElementById("icone-olho");
const mensagemSucesso = document.getElementById("mensagem-sucesso");
const mensagemLogin = document.getElementById("mensagem-login");

// Máscara de CPF (apenas se existir na página)
if (cpf) {
  cpf.addEventListener("input", (e) => {
    e.target.value = e.target.value
      .replace(/\D/g, "")
      .slice(0, 11)
      .replace(/(\d{3})(\d)/, "$1.$2")
      .replace(/(\d{3})(\d)/, "$1.$2")
      .replace(/(\d{3})(\d{1,2})$/, "$1-$2");
  });
}

// Máscara de telefone (apenas se existir na página)
if (telefone) {
  telefone.addEventListener("input", (e) => {
    const digitos = e.target.value.replace(/\D/g, "").slice(0, 11);
    e.target.value =
      digitos.length <= 10
        ? digitos.replace(/(\d{2})(\d)/, "($1) $2").replace(/(\d{4})(\d)/, "$1-$2")
        : digitos.replace(/(\d{2})(\d)/, "($1) $2").replace(/(\d{5})(\d)/, "$1-$2");
  });
}

// Mostrar ou ocultar senha
if (toggleSenha && senha && iconeOlho) {
  toggleSenha.addEventListener("click", () => {
    const estaOculta = senha.type === "password";
    senha.type = estaOculta ? "text" : "password";

    iconeOlho.innerHTML = estaOculta
      ? `
        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
        <line x1="1" y1="1" x2="23" y2="23"></line>
      `
      : `
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
        <circle cx="12" cy="12" r="3"></circle>
      `;
  });
}

// Envio do formulário de cadastro direto para o PHP
if (formCadastro) {
  formCadastro.addEventListener("submit", async (e) => {
    e.preventDefault();

    const dadosForm = new FormData(formCadastro);

    try {
      const resposta = await fetch("PHP/cadastrar.php", {
        method: "POST",
        body: dadosForm,
      });

      const textoResposta = await resposta.text();

      if (resposta.ok) {
        if (mensagemSucesso) {
          mensagemSucesso.textContent = textoResposta || "Cadastro realizado com sucesso!";
          mensagemSucesso.style.display = "block";

          setTimeout(() => {
            mensagemSucesso.style.display = "none";
          }, 4000);
        }

        formCadastro.reset();
        if (senha && iconeOlho) {
          senha.type = "password";
          iconeOlho.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
          `;
        }
      } else {
        alert("Erro retornado pelo PHP: " + textoResposta);
      }
    } catch (erro) {
      console.error("Erro ao enviar formulário:", erro);
      alert("Não foi possível conectar ao servidor.");
    }
  });
}

// Envio do formulário de login com redirecionamento para a Home
if (formLogin) {
  formLogin.addEventListener("submit", async (e) => {
    e.preventDefault();

    const dadosLogin = new FormData(formLogin);

    try {
      const resposta = await fetch("PHP/login.php", {
        method: "POST",
        body: dadosLogin,
      });

      if (resposta.ok) {
        if (mensagemLogin) {
          mensagemLogin.textContent = "Login realizado com sucesso! Redirecionando...";
          mensagemLogin.style.display = "block";
        }

        setTimeout(() => {
          window.location.href = "home.html";
        }, 1200);
      } else {
        const textoErro = await resposta.text();
        alert("Erro no login: " + textoErro);
      }
    } catch (erro) {
      console.error("Erro ao conectar:", erro);
      alert("Não foi possível conectar ao servidor.");
    }
  });
}