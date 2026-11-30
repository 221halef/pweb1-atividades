<?php

declare(strict_types=1);

namespace App\Domain\Feira;

use InvalidArgumentException;

abstract class Produto
{
    private string $nome;
    private float $preco;

    public function __construct(string $nome, float $preco)
    {
        if (trim($nome) === '') {
            throw new InvalidArgumentException('O nome não pode ficar vazio.');
        }

        if ($preco <= 0) {
            throw new InvalidArgumentException('O preço deve ser maior que zero.');
        }

        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    abstract public function tipo(): string;

    abstract public function calcularPreco(float $quantidade): float;

    public function paraArray(): array
    {
        return [
            'nome' => $this->nome,
            'tipo' => $this->tipo(),
            'preco' => $this->preco,
        ];
    }
}
