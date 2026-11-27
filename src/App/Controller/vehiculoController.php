<?php 
namespace App\Controller;

use Models\Vehiculo;
use Models\Moto;
use Models\Auto;
use view\VistaVehiculo;

class VehiculoController{
    private $vista;
    /**
     * @param Vistavehiculo $vista
     */
    public function __construct(VistaVehiculo $vista) {
        $this->vista = $vista;
    }

    //DEMOSTRACION
    public function demostrar(){
        $this->vista->mostrarTItulo("Demostración de POO - Vehiculos MVC ADSO 3314171");
        $vehiculos = array (
            new Vehiculo("Genérica", "vehiculo", "Disponible"),
            new Auto("Ford", "Nuevesito",2),
            new Auto("Volkswagen", "Usado",5),
            new Moto("Yamaha", "Nuevo",150),
            new Moto("Suzuki", "En reparacion",250),
        );

        $this->vista->mostrarSeparador();

        foreach ($vehiculos as $vehiculo){
            $this->vista->mostrarVehiculo($vehiculo);
        }
        $this->vista->mostrarSeparador();
    }
}