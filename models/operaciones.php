<?php 
class Operaciones{
    private $nombre;
    private $numeros;

    public function __construct($nombre, array $numeros){
        $this->nombre=$nombre;
        $this->numeros=$numeros;
    }

    // Obtener el nombre del usuario

    function ObtenerNombre(){
        return $this->nombre;
        
    }

    // Obtener números 

    function ObtenerNumeros(){
        return $this->numeros;
    }

    // Calcular la média 

    public function Media(){

        $n = count($this->numeros); #Se cuenta cuantos elementos tiene el arreglo
        if($n===0){
            return 0;
        }
        $suma = 0; #Se crea una variable acumuladora que sumará los valores 

    for($i = 0 ; $i < $n; $i++){ #Se empieza un contador en cero y el buvle se va a repetir mientras $i sea menor que $n
        $suma += $this->numeros[$i]; #Toma cada número del array y lo suma en la variable $suma
    }
    return $suma / $n; # se dividen la suma total por la cantidad de números ingresados
    }

    // Calcular la desviación
     public function Desviacion(){
        $n = count($this->numeros);
        if ($n === 0) {
            return 0;
        } 

    $media = $this->Media(); #Se llama a el metodo que calcula la desviación

    $sumatoria = 0; #se inicializa la variable en 0
    for($i = 0; $i < $n; $i++){ #Se recorren los números del array 
        $sumatoria += pow($this->numeros[$i] - $media, 2); #Se resta la media,se eleva al cuadrado y se suma el resultado a la variable $sumatoria
    }

    $varianza=$sumatoria / $n; #Se divide la sumatoria entre $n y se guarda en la variable $varianza

    return sqrt($varianza); #Se devuelve el resultado sacando la raíz cuadrada osea la desviación 

}

}