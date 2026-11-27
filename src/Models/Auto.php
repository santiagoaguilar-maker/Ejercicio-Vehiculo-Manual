<?php
namespace Models;
use Models\Vehiculo;

class Auto extends Vehiculo{
    private $numeroPuertas;

    public function __construct($marca, $estado, $numeroPuertas){
        parent::__construct($marca, "Auto", $estado);
        $this->numeroPuertas = $numeroPuertas;
    }

    public function getNumeroPuertas(){
        return $this->numeroPuertas;
    }

    public function setNumeroPuertas(){
        return $this->numeroPuertas;
    }


    public function mostrarInfo(){
return parent::mostrarInfo() . " | Puertas: {$this-> numeroPuertas}";
    }
    
}