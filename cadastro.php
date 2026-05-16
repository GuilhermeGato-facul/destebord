<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar</title>
</head>
<style>

  body {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: #f5f7fa;
    font-size: 1.5em;
}

  .login-container {
    background: white;
    padding: 40px;
    border-radius: 12px;
    margin: auto;
    width: 320px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}



form {
    display: flex;
    flex-direction: column;
    width: 100%;
}

input {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.btn-primary {
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: #007bff;
    color: white;
    cursor: pointer;
}

.btn-secondary {
    background: none;
    border: none;
    color: #007bff;
    cursor: pointer;
}

.error-alert{
  background-color: #f8d7da;
  color: #721c24;
  padding: 10px;
  border-radius: 4px;
  font-size: 13px;
  margin-bottom: 15px;
  border: 1px solid #f5c6cb;
}
</style>
<body>

    <main class="login-container">
      <form action="autentificacao.php" method="POST">
        <h2 class="login-title">Se cadastre em nossa plataforma</h2>

        <input type="text" id="nome" placeholder="Nome">
        <input type="email" id="email" placeholder="Email">
        <input type="password" id="senha" placeholder="Senha">

<button id="btn-salvar">Cadastrar</button>

        <button class="btn-login">Cadastrar</button>

        <p class="register-text">
          <button class="btn-secondary" type="button" onclick="window.location.href='index.php'"> > 
            Voltar
          </button>
        </p>

        <?php if(isset($_GET["erro"])): ?>
          <p class = "error-alert">Usuário ou senha incorretos!</p> 
        <?php endif; ?>

    </form>
    </main>

<script>
    const btnSalvar = document.getElementById('btn-salvar');

    btnSalvar.addEventListener('click', function(event) {

        event.preventDefault();

        const inputNome = document.getElementById('nome').value.trim();
        const inputEmail = document.getElementById('email').value.trim();
        const inputSenha = document.getElementById('senha').value.trim();

        // validação
        if(inputNome === '' || inputEmail === '' || inputSenha === ''){
            alert('Preencha todos os campos!');
            return;
        }

        // pega lista existente
        let lista = JSON.parse(localStorage.getItem('bancoUsuarios')) || [];

        // verifica email já cadastrado
        const usuarioExiste = lista.find(usuario => usuario.email === inputEmail);

        if(usuarioExiste){
            alert('Este email já está cadastrado!');
            return;
        }

        // cria usuário
        const novoUsuario = {
            nome: inputNome,
            email: inputEmail,
            senha: inputSenha
        };

        // salva
        lista.push(novoUsuario);

        localStorage.setItem('bancoUsuarios', JSON.stringify(lista));

        alert('Usuário cadastrado com sucesso!');

        // limpa campos
        document.getElementById('nome').value = '';
        document.getElementById('email').value = '';
        document.getElementById('senha').value = '';

        // redireciona para login
        window.location.href = 'index.php';
    });
</script>


</body>
</html>


