<?php

require __DIR__ . "/config/conexao-bd.php";
require __DIR__ . "/app/model/animal.php";
require __DIR__ . "/app/repository/AnimaisRepositorio.php";


$animaisRepositorio = new AnimalRepositorio($pdo);
$animaisCavalo = $animaisRepositorio ->getOpcoesAnimais()
;

?>


<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VetYasmim - Controle Veterinário</title>

    <!-- Bootstrap 5 CSS (Única fonte de estilo) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-dark text-light d-flex flex-column min-vh-100">

    <!-- CABEÇALHO / NAVBAR -->
    <header>
        <nav class="navbar navbar-expand-lg bg-black border-bottom border-info border-2 py-3 shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
                    <!-- Ícone de Cruz Veterinária / Coração em SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-heart-pulse-fill text-info" viewBox="0 0 16 16">
                        <path d="M1.475 9C2.702 10.84 4.779 12.871 8 15c3.221-2.129 5.298-4.16 6.525-6H12a.5.5 0 0 1-.464-.314l-1.457-3.642-1.598 5.593a.5.5 0 0 1-.945.049L5.889 6.568l-1.473 2.21A.5.5 0 0 1 4 9H1.475Z"/>
                        <path d="M.88 8C-2.427 1.68 4.41-2 7.823 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C11.59-2 18.426 1.68 15.12 8h-2.783l-1.874-4.686a.5.5 0 0 0-.945.049L7.921 8.956 6.464 5.314a.5.5 0 0 0-.88-.091L3.732 8H.88Z"/>
                    </svg>
                    VetYasmim
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Navegação">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Início</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin.html">Painel de Animais</a>
                        </li>
                    </ul>
                    <form class="d-flex" role="search">
                        <input class="form-control me-2 bg-dark text-light border-secondary" type="search"
                            placeholder="Buscar animal..." aria-label="Search">
                        <button class="btn btn-outline-info" type="submit">Buscar</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- SEÇÃO HERO -->
        <section class="d-flex align-items-center position-relative border-bottom border-info border-4"
            style="min-height: 35vh; background: url('https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?q=80&w=1000&auto=format&fit=crop') center/cover no-repeat;">
            
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-black opacity-75"></div>

            <div class="container position-relative z-1 py-5">
                <div class="row">
                    <div class="col-md-8 col-lg-6">
                        <h1 class="display-3 fw-bold text-white mb-3">
                            Vet<span class="text-info">Yasmim</span>
                        </h1>
                        <p class="lead text-light mb-4">
                            Sistema de controle e prontuário para Haras e Clínicas Veterinárias. Acompanhe a saúde, peso e registro dos seus animais.
                        </p>
                        <div class="d-flex gap-3">
                            <a href="#animais" class="btn btn-info text-dark fw-bold btn-lg px-4 shadow-sm">
                                Ver Pacientes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SEÇÃO LISTA DE ANIMAIS -->
        <section id="animais" class="py-5 bg-dark">
            <div class="container mb-4">
                <h2 class="fw-bold text-info border-start border-info border-4 ps-3">Animais Cadastrados</h2>
                <p class="text-secondary">Lista de pacientes acompanhados no momento (Visualização Pública).</p>
            </div>

            <div class="container">
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">

                    <?php foreach ($animais as $animal):?>
                    <!-- CARD ANIMAL 1 (Cavalo) -->
                    <div class="col">
                        <div class="card h-100 border-info shadow-sm bg-black">
                            <div class="row g-0 h-100">
                                <div class="col-5">
                                    <img src="https://images.unsplash.com/photo-1551884831-bbf3cdc6469e?q=80&w=400&auto=format&fit=crop"
                                        class="img-fluid w-100 h-100 object-fit-cover rounded-start"
                                        alt="Cavalo"
                                        onerror="this.src='https://placehold.co/400x600/12140e/0dcaf0?text=Animal'">
                                </div>
                                <div class="col-7">
                                    <div class="card-body p-3 d-flex flex-column h-100">
                                        <h5 class="card-title fw-bold text-white mb-1"><?php echo $animal['nome']?></h5>
                                        <span class="badge bg-info text-dark w-50 mb-3"><?php echo $animal['especie']?></span>

                                        <ul class="list-group list-group-flush mt-auto border-top border-secondary pt-2">
                                            <li class="list-group-item bg-transparent text-light px-0 py-1 border-0 small">
                                                <strong class="text-info">Idade:</strong> <?php echo $animal['idade']?>
                                            </li>
                                            <li class="list-group-item bg-transparent text-light px-0 py-1 border-0 small">
                                                <strong class="text-info">Peso:</strong> <?php echo $animal['peso']?>
                                            </li>
                                            <li class="list-group-item bg-transparent text-light px-0 py-1 border-0 small">
                                                <strong class="text-info">Raça:</strong> <?php echo $animal['raca']?>
                                            </li>
                                            <li class="list-group-item bg-transparent text-light px-0 py-1 border-0 small">
                                                <strong class="text-info">Sexo:</strong> <?php echo $animal['sexo']?>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-black py-4 border-top border-info border-2 mt-auto">
        <div class="container text-center text-secondary">
            <p class="mb-0">&copy; 2026 VetYasmim. Desenvolvido para as aulas de PHP.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</body>

</html>