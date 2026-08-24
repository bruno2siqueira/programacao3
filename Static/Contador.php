<?php

class Contador {
    // Propriedade estática privada
    private static $total = 0;

    // Construtor executado no 'new'
    public function __construct() {
        self::$total++; // Incrementa a classe
    }

    // Método estático para ler o total
    public static function getTotal() {
        return self::$total;
    }
}

$obj1 = new Contador();
$obj2 = new Contador();
$obj3 = new Contador();

echo Contador::getTotal(); // Imprime 3 


?>