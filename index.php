
<?php
// Inicia a sessão para armazenar os dados da partida
session_start();
$titulo = "Jogo da Velha";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?></title>
    <link rel="stylesheet" href="/jogo_velha/frontend/style.css?v=4">
</head>
<body>
    <div class="container">
        <!-- PAINEL DO PLACAR -->
        <aside class="painel-placar">
            <div class="ponto jogador-x">
                <span class="simbolo">X</span>
                <span class="nome">Jogador X</span>
                <strong id="placarX">0</strong>
            </div>
            <div class="empates">
                <span>Empates</span>
                <strong id="placarEmpates">0</strong>
            </div>
            <div class="ponto jogador-o">
                <span class="simbolo">O</span>
                <span class="nome">Jogador O</span>
                <strong id="placarO">0</strong>
            </div>
        </aside>
        <!-- ÁREA DO JOGO -->
        <main class="area-jogo">
            <h1><?php echo $titulo; ?></h1>
            <p id="mensagem">Carregando partida...</p>
            <div id="tabuleiro"></div>
            <button id="reiniciar">
                Reiniciar Partida
            </button>
        </main>
    </div>
    <script src="frontend/script.js"></script>
</body>
</html>
