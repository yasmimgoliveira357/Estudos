<?php

require __DIR__ . "/conexao-bd.php";

// Cria a tabela 'animais' com os campos do prontuário
$sqlCriacaoTabela = "
CREATE TABLE animais (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    tipo TEXT NOT NULL,         
    idade TEXT NOT NULL,
    peso REAL NOT NULL,
    raca TEXT NOT NULL,
    sexo TEXT NOT NULL,
    imagem TEXT NOT NULL
);";

$pdo->exec($sqlCriacaoTabela);
echo "Banco de dados e tabela 'animais' criados com sucesso!\n";