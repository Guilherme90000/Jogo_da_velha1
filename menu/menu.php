
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Jogo da Velha - Menu</title>

    <!-- CSS exclusivo do menu -->
    <link rel="stylesheet" href="menu.css">
</head>
<body>

    <main class="menu-container">

        <h1>JOGO DA VELHA</h1>

        <p class="subtitulo">Escolha uma opção para continuar</p>

        <nav class="menu-opcoes">

            <!-- Botão para iniciar o jogo -->
            <a href="../index.php" class="botao-menu">
                Jogar
            </a>

            <!-- ALTERADO: adicionamos o ID -->
            <button type="button" class="botao-menu" id="btnPersonalizar">
                Personalizar
            </button>

            <!-- ALTERADO: adicionamos o ID -->
            <button type="button" class="botao-menu" id="btnTema">
                Tema
            </button>

        </nav>

    </main>

    <!-- JavaScript exclusivo do menu -->
    <script src="menu.js?v=2"></script>

</body>
</html>
