export class YGCard extends HTMLElement {

    constructor()
    {
        super();
    }


    connectedCallback()
    {

        let descricao = this.getAttribute('descricao');
        let nome = this.innerHTML;
        let altura = this.getAttribute('alturaJogador');
        let img = this.getAttribute('imgJogador');
        let peso = this.getAttribute('pesoJogador');
        let genero = this.getAttribute('generoJogador');
        let cidade = this.getAttribute('cidadeJogador');
        let posicao = this.getAttribute('posicaoJogador');
        let modulo = this.getAttribute('moduloJogador');
        let idade = this.getAttribute('idadeJogador');

        this.innerHTML = `    
            <div class="card mb-3" style="max-width: 540px;">
      <div class="row g-0">
        <div class="col-md-4">
          
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h5 class="card-title">${nome}</h5>
            <p class="card-text">descrição</p>
            <span class="fw-bold">Idade: </span><small class="text-body-secondary">${idade}</small><br>
            <span class="fw-bold">Altura: </span><small class="text-body-secondary">${altura}</small><br>
            <span class="fw-bold">Peso: </span><small class="text-body-secondary">${peso}</small><br>
            <span class="fw-bold">Gênero: </span><small class="text-body-secondary">${genero}</small><br>
            <span class="fw-bold">cidade: </span><small class="text-body-secondary">${cidade}</small><br>
            <span class="fw-bold">Posição: </span><small class="text-body-secondary">${posicao}</small><br>
            <span class="fw-bold">Módulo: </span><small class="text-body-secondary">${modulo}</small><br>
          </div>
        </div>
      </div>
    </div>`
    }
}

