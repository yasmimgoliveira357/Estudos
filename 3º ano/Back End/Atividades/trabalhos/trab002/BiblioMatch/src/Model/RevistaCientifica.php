<?php

class Livro extends MaterialDidatico
{
    public function __construct(
        string $titulo,
        int $anoPublicacao, 
        EstadoConservacao $estadoConservacao,
        public readonly int $qtdArquivos
    )
    {
        return parent::__construct($titulo, $anoPublicacao, $estadoConservacao);
    }

    public function calcularDiasEmprestimo():float
    {
        return $this->qtdArquivos*2;
    }
}