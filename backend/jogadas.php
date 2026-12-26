
<?php
session_start();
// Importa os arquivos necessários.
require_once __DIR__ . '/tabuleiro.php';
require_once __DIR__ . '/vencedor.php';
header('Content-Type: application/json; charset=utf-8');
// placar
if(!isset($_SESSION['placar'])){
    $_SESSION['placar'] = [
        'X' => 0,
        'O' => 0,
        'empates' => 0
    ];
}
// Cria uma nova partida.
function iniciarPartida(): array
{// Cria o tabuleiro vazio e define o jogador atual como 'X'.
    return [
        'tabuleiro' => criarTabuleiro(),
        'jogadorAtual' => 'X',
        'vencedor' => null,
        'empate' => false
    ];
}
// Verifica se já existe uma partida.
if (!isset($_SESSION['partida'])) {
    $_SESSION['partida'] = iniciarPartida();
}
// Consulta a partida (GET).
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'partida' => $_SESSION['partida'],
        'placar' => $_SESSION['placar']
            ]);
    exit;
}
// Verifica se o método é POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'erro' => 'Metodo nao permitido'
    ]); exit;
}
// Recebe os dados enviados pelo JavaScript.
$dados = json_decode(file_get_contents('php://input'), true);
// ADICIONE ESTE BLOCO PARA TRATAR O REINÍCIO:
if (is_array($dados) && isset($dados['reiniciar']) && $dados['reiniciar'] === true) {
    $_SESSION['partida'] = iniciarPartida();
    echo json_encode(
    [
    'partida'=> $_SESSION['partida'],
    'placar'=> $_SESSION['placar']
    ]);
    exit;
}
if (
    !is_array($dados) ||
    !isset($dados['linha'], $dados['coluna']) ||
    !is_int($dados['linha']) ||
    !is_int($dados['coluna'])
) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'Linha e coluna devem ser números inteiros.'
    ]); 
    exit;
}
// Acessa a partida atual.
$partida = &$_SESSION['partida'];
$linha = $dados['linha'];
$coluna = $dados['coluna'];
// Verifica se a posição é válida.
if (
    $linha < 0 || $linha > 2 ||
    $coluna < 0 || $coluna > 2
) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'Posição inválida.'
    ]); exit;
}
// Verifica se a partida terminou.
if ($partida['vencedor'] !== null || $partida['empate'] === true) {
    http_response_code(400);
    echo json_encode([
        'erro' => 'A partida já terminou.'
    ]); exit;
}
// Verifica se a casa está ocupada.
if ($partida['tabuleiro'][$linha][$coluna] !== '') {
    http_response_code(400);
    echo json_encode([
        'erro' => 'Essa posição já está ocupada.'
    ]);exit;
}
// Atualiza o tabuleiro com a jogada do jogador atual.
$partida['tabuleiro'][$linha][$coluna] = $partida['jogadorAtual'];
$partida['vencedor'] = verificarVencedor($partida['tabuleiro']);
$casas = array_merge(...$partida['tabuleiro']);
$partida['empate'] = (
    $partida['vencedor'] === null &&
    !in_array('', $casas, true)
);
//NOVO: contabiliza a vitoria ou o empate
if ($partida['vencedor'] !== null) {
    $_SESSION['placar'][$partida['vencedor']]++;
} elseif ($partida['empate'] === true) {
    $_SESSION['placar']['empates']++;
}
// Alterna o jogador atual, caso a partida não tenha terminado.
if ($partida['vencedor'] === null && !$partida['empate']) {
    if ($partida['jogadorAtual'] === 'X') {
        $partida['jogadorAtual'] = 'O';
    } else {
        $partida['jogadorAtual'] = 'X';
    }
}
echo json_encode([
    'partida'=> $partida,
    'placar'=> $_SESSION ['placar']
    ]);

?>
