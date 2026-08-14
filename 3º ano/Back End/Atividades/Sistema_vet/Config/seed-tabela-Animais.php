<?php

require __DIR__ . "/conexao-bd.php";

// 2. Execução dos INSERTs com os animais extraídos dos cards do HTML
$sql = "
    INSERT INTO animais (nome, tipo, idade, peso, raca, sexo, imagem) VALUES 
    ('Trovão', 'Cavalo', '5 anos', 450.00, 'Mangalarga', 'Macho', 'https://images.unsplash.com/photo-1551884831-bbf3cdc6469e?q=80&w=400&auto=format&fit=crop'),
    ('Princesa', 'Égua', '3 anos', 390.00, 'Quarto de Milha', 'Fêmea', 'https://images.unsplash.com/photo-1598974357801-cb810c066205?q=80&w=400&auto=format&fit=crop'),
    ('Rex', 'Cachorro', '4 anos', 25.00, 'Pastor Alemão', 'Macho', 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?q=80&w=400&auto=format&fit=crop');
    ";

$pdo->exec($sql);
echo "Banco de dados populado com sucesso!\n";