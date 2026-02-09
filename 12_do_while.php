<?php

    //si necesitas al menos una interaccion segura 
    //y despues una evaluacion usa do while

    //validacion simple
    
    do {
        $respuesta = "no";
        echo "¿continuar? (si/no): $respuesta";
    }   while ($respuesta ==="si");

    echo "<hr>";

    //interacion garantizada


    $contador = 1;
    do {
        echo "Ejecucion #$contador";
        $contador = $contador +1;
        echo "<br>";
    }while ($contador <= 3);
    
?>