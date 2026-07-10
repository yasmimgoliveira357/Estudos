//Declaração e Captura dos itens no HTML
const inputItem = document.getElementById('input-item');
const botaoAdicionar = document.getElementById('adicionar-item');
const listaDeCompras = document.getElementById('lista-de-compras');

let contador = 0;

//Fofoqueiro de Eventos
botaoAdicionar.addEventListener('click', (evento)=>{
    evento.preventDefault();

    //Verifica se o Usuário Preencheu ou Não o Campo de Input
    if(inputItem.value == "")
    {
        alert("Por favor, coloque algum item no campo");
        return
    }

    //Cria o LI do HTML
    const itemDaLista = document.createElement('li');
    
    //Cria a Div e Inclua as Classes
    const containerDaLista = document.createElement('div');
    containerDaLista.classList = document.createElement('lista-item-container');

    //Cria o 'input' do formulário e adiciona os atributos tipo e ID
    const inputDaLista = document.createElement('input');
    inputDaLista.type = ('cheackbox');
    inputDaLista.id = ('checkbox-' + contador++);

    //Cria o paragráfo na lista
    const nomeItemDaLista = document.createElement('p');
    nomeItemDaLista.innerText = inputItem.value;

    //Amarrar os elementos herdados (pai - apendicite da criança(appendChild))
    containerDaLista.appendChild(inputDaLista);
    containerDaLista.appendChild(inputItem);

    itemDaLista.appendChild(containerDaLista);
    console.log(itemDaLista);
})