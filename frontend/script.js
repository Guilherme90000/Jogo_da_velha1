
// Configuração da API
const API = 'backend/jogadas.php';
const tabuleiro = document.getElementById('tabuleiro');
const mensagem = document.getElementById('mensagem');
const reiniciar = document.getElementById('reiniciar');
let timeReinicio = null;
// NOVO: elementos do placar
const placarX = document.getElementById('placarX');
const placarO = document.getElementById('placarO');
const placarEmpates = document.getElementById('placarEmpates');
// NOVO: atualiza os números do placar
function atualizarPlacar(placar) {
    placarX.textContent = placar.X;
    placarO.textContent = placar.O;
    placarEmpates.textContent = placar.empates;
}
// Carrega a partida
async function carregarPartida() {
    const resposta = await fetch(API);
    const dados = await resposta.json();
    // ALTERADO: separa partida e placar
    mostrarTabuleiro(dados.partida);
    atualizarPlacar(dados.placar);
}
// Função para reiniciar a partida
async function partidaReiniciada() {
    const resposta = await fetch(API, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ reiniciar: true })
    });
    const dados = await resposta.json();
    if (!resposta.ok) {
        mensagem.textContent = dados.erro;
        return;
    }
    // ALTERADO: atualiza a partida e mantém o placar
    mostrarTabuleiro(dados.partida);
    atualizarPlacar(dados.placar);
}
// Exibe o tabuleiro e a mensagem de status
function mostrarTabuleiro(partida, jogadaRecente = null) {
    console.log("ENTROU NA FUNÇÃO mostrarTabuleiro!");
    tabuleiro.innerHTML = '';
    // Identifica a combinação vencedora
    const combinacaoVencedora = partida.vencedor !== null
        ? encontrarVencedor(partida.tabuleiro, partida.vencedor)
        : [];
    console.log("Vencedor:", partida.vencedor);
    console.log("Combinação vencedora:", combinacaoVencedora);
    partida.tabuleiro.forEach((linha, i) => {
        linha.forEach((valor, j) => {
            const botao = document.createElement('button');
            botao.classList.add('casa');
            botao.textContent = valor;
            // Verifica se esta casa faz parte da combinação vencedora
            const casaVencedora = combinacaoVencedora.some(([linha, coluna]) => {
                return linha === i && coluna === j;
            });
            // Adiciona o destaque visual
            if (casaVencedora) {
                botao.classList.add('destaque-vencedor');
            }
            // Define as cores dos jogadores
            if (valor === 'X') {
                botao.classList.add('jogador-x');
            } else if (valor === 'O') {
                botao.classList.add('jogador-o');
            }
            // Aplica animação somente na última jogada
            if (
                jogadaRecente !== null &&
                jogadaRecente.linha === i &&
                jogadaRecente.coluna === j
            ) {
                botao.classList.add('animar-marca');
            }
            // Bloqueia casas ocupadas ou partidas encerradas
            botao.disabled =
                valor !== '' ||
                partida.vencedor !== null ||
                partida.empate;
            // Evento para realizar uma jogada
            botao.addEventListener('click', () => {
                fazerJogada(i, j);
            });
            tabuleiro.appendChild(botao);
        });
    });
    // Atualiza a mensagem de status
    if (partida.vencedor !== null) {
        mensagem.textContent =
            'O jogador ' + partida.vencedor + ' venceu!';
    } else if (partida.empate) {
        mensagem.textContent =
            'A partida terminou empatada!';
    } else {
        mensagem.textContent =
            'Vez do jogador: ' + partida.jogadorAtual;
    }
}
// Envia a jogada para o backend
async function fazerJogada(linha, coluna) {
    const resposta = await fetch(API, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            linha: linha,
            coluna: coluna
        })
    });
    const dados = await resposta.json();
    if (!resposta.ok) {
        mensagem.textContent = dados.erro;
        return;
    }
    // ALTERADO: atualiza o tabuleiro e o placar
    mostrarTabuleiro(dados.partida, {
        linha: linha,
        coluna: coluna
    });
    atualizarPlacar(dados.placar);
    if (dados.partida.vencedor !== null || dados.partida.empate) {
        clearTimeout(timerReinicio);
        timerReinicio = setTimeout(() => {
            partidaReiniciada();
        }, 1800);
    }
}
function encontrarVencedor(tabuleiro, vencedor) {
    const combinacoes = [
        [[0,0],[0,1],[0,2]],
        [[1,0],[1,1],[1,2]],
        [[2,0],[2,1],[2,2]],

        [[0,0],[1,0],[2,0]],
        [[0,1],[1,1],[2,1]],
        [[0,2],[1,2],[2,2]],

        [[0,0],[1,1],[2,2]],
        [[0,2],[1,1],[2,0]]
    ];
    // esse para é 
    for (const combinacao of combinacoes) {
        const venceu = combinacao.every(([linha, coluna]) => {
            return (
                Array.isArray(tabuleiro[linha]) &&
                tabuleiro[linha][coluna] === vencedor
            );
        });
        if (venceu) {
            return combinacao;
        }
    }
    return [];
}
// Evento do botão de reiniciar
reiniciar.addEventListener('click', partidaReiniciada);
// Carrega a partida ao abrir a página
carregarPartida();

