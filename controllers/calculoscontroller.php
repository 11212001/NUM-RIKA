<?php
require_once '../models/operaciones.php';

if($_SERVER['REQUEST_METHOD']=== 'POST') { //Verifica que se lleno el formulario
    $nombre = $_POST['nombre']??'';
    $numerosInput = $_POST['numeros'] ??''; //  Trae los datos del formulario

    $numeros = array_map('floatval',preg_split('/[,\s]+/',$numerosInput)); //Convierte el texto en un array numérico y cada valor en un decimal

    $operacion= new Operaciones($nombre,$numeros);

    $media = $operacion->media(); //Utiliza los métodos de la clase Operacion
    $desviacion = $operacion->desviacion();

    include '../views/resultado.php';
}else{
    include '../views/index.html';
}
