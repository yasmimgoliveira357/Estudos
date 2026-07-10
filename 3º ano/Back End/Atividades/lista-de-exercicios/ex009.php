<?php

$numero = [1, 2, 2, 3, 3, 4, 5];

$remover = array_values(array_unique($numero));

var_dump($remover);