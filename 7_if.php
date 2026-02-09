<?php
/*
que es una estructura de control?
-es una estructuraque nos ayuda con el flujo de ejecucion
-de nuestro codigo
 */

//if - es una estructura condicinal 
//donde si la condiciion es verdadera se ejecuta 
/*
    su estructura o declaracion es 
    if (condicion){

    }
*/

    if (true) {
        echo "esta estructura se ejecuto bien";
    }
    echo "<hr>";

    //verificar si un numero es mayor que 18
    $numero = 15;
    if ($numero > 10){
      //interpolacion
        echo "El numero $numero es mayor que 10";
    }
    echo "<hr>";
    //verificar si una variable esta definida y no esta vacia 
    if (isset($texto) && !empty ($texto)) {
        echo "texto valido: $texto";
    }
    echo "<hr>";
    //verificar si una persona tiene acceso
    $estaRegistrado = true;
    if ($estaRegistrado) {
        echo "acceso concedido al sistema :D";
        #code...
    }
    ?>