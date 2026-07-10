export class DZNavBar extends HTMLElement {

    constructor()
    {
        super();
    }


    connectedCallback()
    {
        this.innerHTML = `    
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                    <div class="container-fluid">

                        <a class="navbar-brand" href="#">MeuPortifólio</a>

                        <!-- Botão Hamburguer para Telas Menores -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                
                                <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="pag2.html">Início</a>
                                </li>
                                
                                <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Serviços
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-menu-item dropdown-item" href="#">Php</a></li>
                                    <li><a class="dropdown-menu-item dropdown-item" href="#">JavaScript</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-menu-item dropdown-item" href="#">BancoDeDados</a></li>
                                </ul>
                                </li>
                                <!-- Link Desativado -->
                                <li class="nav-item">
                                <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Restrito</a>
                                </li>
                            </ul>

                            <!-- Barra de Pesquisa Alinhada à Direita -->
                            <form class="d-flex">
                                <input class="form-control me-2" type="search" placeholder="Pesquisar..." aria-label="Search">
                                <button class="btn btn-outline-success" type="submit">Buscar</button>
                            </form>
                        </div>
                    </div>
                </nav>`
    }
}

