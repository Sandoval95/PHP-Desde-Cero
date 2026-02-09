<?php
    //while
    //es una estructura de control de repeticion 
    //que se ejecuta mientras su condicion sea verdadera

    //como hacer un bucle infinito 
    //while (true){
    //     echo "hola";
    // }
    //contar numeros
    $numero =1;
    while ($numero <= 3) {
        echo "el numero es $numero";
        echo "<p>";
        $numero = $numero + 1;
    }

    //repetir un mensaje con while

    $veces = 0;
    while ($veces <= 4) {
        echo "$veces . - hola que tal";
        echo "<br>";
        $veces ++;
    }
        ?>