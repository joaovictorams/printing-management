// menu lateral: em telas largas fica aberto à esquerda por padrão e o
// botão recolhe/expande (a escolha fica salva para as outras páginas);
// em telas pequenas começa fechado e abre por cima do conteúdo
const raiz = document.documentElement;
const telaPequena = window.matchMedia('(max-width: 900px)');

function menuEstaAberto() {
    return telaPequena.matches
        ? raiz.classList.contains('menu-aberto')
        : !raiz.classList.contains('menu-fechado');
}

function definirMenu(aberto) {
    if (telaPequena.matches) {
        raiz.classList.toggle('menu-aberto', aberto);
        return;
    }
    raiz.classList.toggle('menu-fechado', !aberto);
    localStorage.setItem('menuLateral', aberto ? 'aberto' : 'fechado');
}

document.querySelector('#btnMenu').addEventListener('click', function () {
    definirMenu(!menuEstaAberto());
});

document.querySelector('#btnClose').addEventListener('click', function () {
    definirMenu(false);
});

// em telas pequenas, clicar fora do menu aberto fecha ele
document.addEventListener('click', function (event) {
    if (!telaPequena.matches || !raiz.classList.contains('menu-aberto')) return;
    if (event.target.closest('#menu, #btnMenu')) return;
    raiz.classList.remove('menu-aberto');
});

// liga a animação só depois da primeira pintura da página
requestAnimationFrame(function () {
    requestAnimationFrame(function () {
        raiz.classList.add('menu-pronto');
    });
});

// destaca no menu lateral o link da página aberta
document.querySelectorAll('#menu ul li a').forEach(function(link){
    if (link.pathname === location.pathname) link.classList.add('ativo');
});

// busca: filtra os cards da página pelo texto digitado
const campoBusca = document.querySelector('#txtBusca');
const cardsBusca = document.querySelectorAll('.container_arquivoRece, .nova_notificacao');

// ignora acentos e maiúsculas na comparação
function normalizarTexto(texto){
    return texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
}

if (campoBusca && cardsBusca.length === 0) {
    // página sem cards (como o detalhe de um arquivo): a busca não teria o que filtrar
    document.querySelector('#divBusca').style.visibility = 'hidden';
} else if (campoBusca) {
    const semResultado = document.createElement('p');
    semResultado.className = 'aviso_conteudo';
    semResultado.textContent = 'Nenhum arquivo encontrado para essa busca.';
    semResultado.hidden = true;
    cardsBusca[0].parentElement.appendChild(semResultado);

    campoBusca.addEventListener('input', function(){
        const termo = normalizarTexto(campoBusca.value.trim());
        let visiveis = 0;
        cardsBusca.forEach(function(card){
            const mostrar = normalizarTexto(card.textContent).includes(termo);
            card.style.display = mostrar ? '' : 'none';
            if (mostrar) visiveis++;
        });
        semResultado.hidden = visiveis > 0;
    });

    document.querySelector('#btnBusca').addEventListener('click', function(){
        campoBusca.focus();
    });
}
