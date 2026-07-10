//Declaração e captura de itens
const input = document.getElementById('input-item');
const butaoAdicionar = document.getElementById('adicionar-item');
const ul = document.getElementById('lista-de-filmes');

let contador = 0;

//Fofoqueiro de eventos
botaoAdicionar.addEventListener('click', (evento)=>{
    evento.preventDefault();

    //Verifica se o usuário preencheu ou não o campo
    if(inputItem.value = '')
    {
        alert("Preencha o campo determinado, por favor!")
        return;
    }

    //Cria o LI do HTML
    const ul = document.createElement('li');

    //Criar paragrafo da lista
    const nomeItemDaLista = document.createElement('p');
    nomeItemDaLista.innerHTML = inputItem.value;
    
    //Amarrar os elementos herdados (pai - apendicite da criança(appendChild))
    ul.appendChild('li');
    li.appendChild('nomeItemDalista');
})