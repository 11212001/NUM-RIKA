<?php
require_once '../models/operaciones.php';

if($_SERVER['REQUEST_METHOD']=== 'POST') {
    $nombre = $_POST['nombre']??'';
    $numerosInput = $_POST['numeros'] ??'';

    $numeros = array_map('floatval',preg_split('/[,\s]+/',$numerosInput));

    $operacion= new Operaciones($nombre,$numeros);

    $media = $operacion->media();
    $desviacion = $operacion->desviacion();

    include '../views/resultado.php';
}else{
    include '../views/index.html';
}
