<?php

class Produto{
    public string $nome;
    public float $preco;
    public int $quantidade = 0;

    public function __construct(string $nome, float $preco){
        $this->nome = $nome;
        $this->preco = $preco;
    }
    public function adicionarEstoque(int $qtd): void{
        $this->quantidade += $qtd;
    }
    
    public function removerEstoque(int $qtd): bool{
        if($qtd <= $this->quantidade){
            $this->quantidade -= $qtd;
            return true;
        }else{
            return false;
        }
    }
    public function calcularValorTotal(): float{ //retornar o valor total do estoque
        return $this->preco * $this->quantidade;
    }
}

$produto1 = new Produto("Camiseta", 29.99); // criando o obj e passando os valores para o construtor
$produto1->adicionarEstoque(10); // add estoque para obj
echo "Produto: " . $produto1->nome . "\n";
echo "Preço: R$ " . number_format($produto1->preco, 2, ',', '.') . "\n";
echo "Quantidade em estoque: " . $produto1->quantidade . "\n";
echo "Valor total do estoque: R$ " . number_format($produto1->calcularValorTotal(), 2, ',', '.') . "\n";

$produto1->removerEstoque(9); // removendo 9 unidades do estoque
echo "Quantidade em estoque após remoção: " . $produto1->quantidade . "\n";// 1
echo "Valor total do estoque: R$ " . number_format($produto1->calcularValorTotal(), 2, ',', '.') . "\n";

