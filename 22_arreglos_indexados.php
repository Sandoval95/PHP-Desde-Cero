<?php

//que es una arreglo asosciativo 
/*
utilizan claves o (keys), estas son  personalizadas en lugar de usar indices
*/

$persona = array(
    "nombre"=> "juan",
    "edad"=> "25",
    "ciudad"=> "CDMX"
);
$productoa = [
"nombre"=> "laptop",
"precio"=> 10000,
"marca"=>"Dell"

];

//acceso:
echo $persona["nombre"] ;

//agregar elementos
$persona["profesion"] = "ing";

var_dump($persona);
echo "</pre>";