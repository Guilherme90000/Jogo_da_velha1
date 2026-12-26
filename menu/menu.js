
/* ================================= */
/* FUNCIONALIDADES DO MENU */
/* ================================= */
// ALTERADO: agora os IDs estão entre aspas
const btnPersonalizar = document.getElementById('btnPersonalizar');
const btnTema = document.getElementById('btnTema');
/* ================================= */
/* PERSONALIZAÇÃO DOS JOGADORES */
/* ================================= */
btnPersonalizar.addEventListener('click', function () {
    // Solicita o nome do jogador X
    const nomeX = prompt('Digite o nome do Jogador X:');
    if (nomeX === null || nomeX.trim() === '') {
        return;
    }
    // Solicita o nome do jogador O
    const nomeO = prompt('Digite o nome do Jogador O:');
    if (nomeO === null || nomeO.trim() === '') {
        return;
    }
    // Salva os nomes no navegador
    localStorage.setItem('nomeX', nomeX.trim());
    localStorage.setItem('nomeO', nomeO.trim());
    alert('Nomes dos jogadores salvos com sucesso!');
});

/* ================================= */
/* ALTERAR TEMA */
/* ================================= */
// Recupera o tema salvo
const temaSalvo = localStorage.getItem('tema');
if (temaSalvo === 'claro') {
    document.body.classList.add('tema-claro');
}
// Alterna entre tema claro e escuro
btnTema.addEventListener('click', function () {
    document.body.classList.toggle('tema-claro');
    // Identifica o tema atual
    const temaAtual = document.body.classList.contains('tema-claro')
        ? 'claro'
        : 'escuro';
    // Salva a escolha no navegador
    localStorage.setItem('tema', temaAtual);

});
