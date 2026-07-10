<?php

class Livro extends MaterialDidatico
{
    public function __construct(
        string $titulo,
        int $anoPublicacao, 
        EstadoConservacao $estadoConservacao,
        public readonly int $qtdPaginas
    )
    {
        return parent::__construct($titulo, $anoPublicacao, $estadoConservacao);
    }

    public function calcularDiasEmprestimo():float
    {
        return $this->qtdPaginas/50;
    }
}