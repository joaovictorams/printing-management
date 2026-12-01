const modal = document.querySelector('.modal-container');

const toggleMenu = document.querySelector('.menu');

function menuDropDown(){
    if (toggleMenu) toggleMenu.classList.toggle('active');
}

function openModal(){
    if (modal) modal.classList.add('active');
}
function closseModal(){
    if (modal) modal.classList.remove('active');
}

// fecha o menu do perfil ao clicar fora dele ou apertar Esc
document.addEventListener('click', function(event){
    if (!toggleMenu || !toggleMenu.classList.contains('active')) return;
    if (event.target.closest('.menu, .notificacion_profile, .profile')) return;
    toggleMenu.classList.remove('active');
});

document.addEventListener('keydown', function(event){
    if (event.key === 'Escape' && toggleMenu) toggleMenu.classList.remove('active');
});

// destaca no menu o link da página aberta
document.querySelectorAll('.menu_container ul li a').forEach(function(link){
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
    // página sem cards (como o formulário de envio): a busca não teria o que filtrar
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
