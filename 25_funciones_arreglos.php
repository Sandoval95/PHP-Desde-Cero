<?php

    $numeros = [1,2,3,4,5,];
    //contar elementos con un arreglo 
    echo "<h4>contar elementos de un arreglo</h4>";
    echo count ($numeros);
    echo "<hr>";
    //agregar al final de un arreglo
    array_push($numeros, 6);
    echo "<pre>";
    var_dump($numeros);
    echo "/pre>";
    echo "<hr>";
    //agregar al iniciodel arreglo 
    array_unshift($numeros, 100);
    echo "<pre>";
    var_dump($numeros);
    echo "</pres";
    //eliminar le final de una arreglo 
    $elimino = array_pop($numeros);
    echo $elimino;
    echo "<pre>";
    var_dump($numeros);
    echo "</pre>";

?>