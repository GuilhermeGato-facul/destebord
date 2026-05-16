<!DOCTYPE html>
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