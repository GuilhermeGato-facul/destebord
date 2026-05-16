<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login page</title>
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

.btn-login {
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
        <h2 class="login-title">Entre com sua conta</h2>

        <input type="email" id="loginEmail" placeholder="Email">
        <input type="password" id="loginSenha" placeholder="Senha">

        <button id="btn-login">Entrar</button>

        <p class="register-text">
          Não está registrado?
          <button class="btn-secondary" type="button" onclick="window.location.href='cadastro.php'"> > 
            Criar conta
          </button>
        </p>

        <?php if(isset($_GET["erro"])): ?>
          <p class = "error-alert">Usuário ou senha incorretos!</p> 
        <?php endif; ?>

    </form>
    </main>

<script>

    const btnLogin = document.getElementById('btn-login');

    btnLogin.addEventListener('click', function(event) {

        event.preventDefault();

        const email = document.getElementById('loginEmail').value.trim();
        const senha = document.getElementById('loginSenha').value.trim();

        // pega usuários cadastrados
        let listaUsuarios = JSON.parse(localStorage.getItem('bancoUsuarios')) || [];

        // procura usuário
        const usuarioEncontrado = listaUsuarios.find(usuario =>
            usuario.email === email &&
            usuario.senha === senha
        );

        // verifica login
        if(usuarioEncontrado){

            // salva sessão
            localStorage.setItem(
                'usuarioLogado',
                JSON.stringify(usuarioEncontrado)
            );

            alert('Login realizado com sucesso!');

            // redireciona
            window.location.href = 'dashboard.php';

        } else {

            alert('Email ou senha incorretos!');

        }

    });

</script>



</body>
</html>


=======
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="dash.css">    
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">         
</head>
<body>
    <div class="dashboard-container">
        <nav>
        <?php include 'menu.php'; ?>
        </nav>
           
        <main>
            <section class="container-cards">
                <article>
                    <h2>Módulo de Usuários</h2>
                    <p>Gerencie os acessos e permissões do sistema nesta área.</p>
                    <a href="tabela.php" class="btn">Acessar</a>
                </article>

                <article>
                    <h2>Cadastro de Usuario</h2>
                    <p>Cadastre usuarios.</p>
                    <a href="cad-usuarios.php" class="btn">Acessar</a>
                </article>          
                
                <article>
                    <h2>Cadastro de Banco de Dados</h2>
                    <p>Configurações de DB.</p>
                    <a href="#" class="btn">Acessar</a>
                </article>                  
            </section>
        </main>
    </div>    

    <footer>
        <?php include 'footer.php'; ?>
    </footer>
</body>
</html>