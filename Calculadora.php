<?php

class Calculadora
{
    private $valor1;
    private $valor2;
    private $resultado;
    public function somar($valor1,$valor2)
    {
        $this->resultado = $valor1 + $valor2; //$this chama a variável que está fora da function
        return $this->resultado;
    }
    public function subtrair($valor1,$valor2)
    {
        $this->resultado = $valor1 - $valor2; //$this chama a variável que está fora da function
        return $this->resultado;
    }
    public function multiplicar($valor1,$valor2)
    {
        $this->resultado = $valor1 * $valor2; //$this chama a variável que está fora da function
        return $this->resultado;
    }
    public function dividir($valor1,$valor2)
    {
        $this->resultado = $valor1 / $valor2; //$this chama a variável que está fora da function
        return $this->resultado;
    }
    public function potencia($valor1,$valor2)
    {
        $this->resultado = $valor1 ** $valor2; //$this chama a variável que está fora da function
        return $this->resultado;
    }
    public function raizQuadrada($valor1,$valor2)
    {
        $this->resultado = $valor1 ** 0.5; //$this chama a variável que está fora da function
        return $this->resultado;
    }
    public function media($valor1,$valor2)
    {
        $this->resultado = ($valor1 + $valor2)/2; //$this chama a variável que está fora da function
        return $this->resultado;
    }
    public function restoDivisao($valor1,$valor2)
    {
        $this->resultado = $valor1 % $valor2; //$this chama a variável que está fora da function
        return $this->resultado;
    }
}