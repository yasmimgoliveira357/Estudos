<?php

//A classe "Animal" representa um animal com atributos comum a todos os tipos de animais
class Animal 
{
    //Definindo as minhas variaveis, sendo esse Id a indentifcação que é fornecida pela tabela do Banco de Dados
    //"Private" significa que não permitida a modificar e acessar a informação
    public function __construct(
        private int $id,
        private string $nome,
        private string $especie,
        private int $idade,
        private float $peso,
        private string $raca,
        private string $sexo){}

    //Parte onde esta definindo o que vai retornar nas minhas variaveis

    public function getId() : int
    {
        return $this->id;
    }

    public function getNome() : string
    {
        return $this->nome;
    }

    public function getEspecie() : string
    {
        return $this->especie;
    }

    public function getIdade() : int
    {
        return $this->idade;
    }

    public function getPeso() : float
    {
        return $this->peso;
    }

    public function getRaca() : string
    {
        return $this->raca;
    }

    public function getSexo() : string
    {
        return $this->sexo;
    }
}