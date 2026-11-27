<?php
namespace Models;
class Vehiculo{
    private $marca;
    private $tipo;
    private $estado;

    public function __construct($marca, $tipo, $estado){
        $this->marca = $marca;
        $this->tipo = $tipo;
        $this->estado = $estado;
    }

public function getMarca(){
    return $this->marca;
}

public function getTipo(){
    return $this->tipo;
}

public function getEstado(){
    return $this->estado;
}

public function setMarca(){
     $this->marca;
}

public function setTipo(){
     $this->tipo;
}

public function setEstado(){
    $this->estado;
}

public function mostrarInfo(){
    return "Marca: {$this->marca} | Tipo: {$this->tipo} | Estado: {$this->estado}";
}
}