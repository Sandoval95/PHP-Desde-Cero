<?php

    $coches =["depotivo", "seddan", "camioneta"];

    for ($i=0; $i<count($coches); $i++) {
        echo "en el indice $i esta" . $coches[$i];
        echo "<br>";
    }

    echo "<hr>";

    //recorrer indexados con foreach
    $numeros = [1,2,3,6,8,9,4];
    foreach ($numeros as $numeros){
        echo $numeros;
        echo "<br>";
        }
        echo "<hr>";

        foreach ($numeros as $indice => $value) {  
            echo "el indice es $indice y el valor es $value";
            echo "<br>";
        }


?>