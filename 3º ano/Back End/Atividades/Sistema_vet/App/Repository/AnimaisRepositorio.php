<?php

require_once __DIR__ . '/../model/animal.php';

class AnimalRepositorio 
{
    //Atributos da Classe AnimalRepositorio
    public function __construct(
        private PDO $pdo
    )
    {
        $this->pdo = $pdo;
    }

    //Métodos da Classe AnimalRepositorio
    public function getOpcoesAnimais():array
    {
        $sql1 = "SELECT * FROM animal WHERE tipo = 'Animal'";
        $statement = $this->pdo->query($sql1);
        $buscarTipoAnimal = $statement ->fetchAll(PDO::FETCH_ASSOC);

        $animaisCavalo = array_map(function ($animal) {
            return new Animal(
                $animal['id'],
                $animal['nome'],
                $animal['especie'],
                $animal['idade'],
                $animal['peso'],
                $animal['raca'],
                $animal['sexo']
            );
        }, $buscarTipoAnimal);
        return $animaisCavalo;
    }
}