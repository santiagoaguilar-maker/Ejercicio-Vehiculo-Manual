<?php

use App\Controller\VehiculoController;
use view\VistaVehiculo;

spl_autoload_register(function (string $class){
$path = str_replace("\\",  "/",  $class).'.php';
$path = 'src/'.$path;
require $path;  
});


$vista = new VistaVehiculo ();
$controller = new VehiculoController($vista);

$controller->demostrar();
