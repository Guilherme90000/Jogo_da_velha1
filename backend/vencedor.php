<?php
// Função para verificar se há um vencedor no tabuleiro
function verificarVencedor(array $tabuleiro): ?string
{
    for ($linha = 0; $linha < 3; $linha++) {
        $valor = $tabuleiro[$linha][0];
        if ($valor !== '' &&
            $valor === $tabuleiro[$linha][1] &&
            $valor === $tabuleiro[$linha][2]) {
            return $valor;
        }
    }
    // Verifica as colunas
    for ($coluna = 0; $coluna < 3; $coluna++) {
        $valor = $tabuleiro[0][$coluna];
        if ($valor !== '' &&
            $valor === $tabuleiro[1][$coluna] &&
            $valor === $tabuleiro[2][$coluna]) {
            return $valor;
        }
    }
    // Verifica as diagonais
    $valor = $tabuleiro[0][0];
    if ($valor !== '' &&
        $valor === $tabuleiro[1][1] &&
        $valor === $tabuleiro[2][2]) {
        return $valor;
    }
    // Verifica a diagonal inversa
    $valor = $tabuleiro[0][2];
    if ($valor !== '' &&
        $valor === $tabuleiro[1][1] &&
        $valor === $tabuleiro[2][0]) {
        return $valor;
    }
    return null;
}