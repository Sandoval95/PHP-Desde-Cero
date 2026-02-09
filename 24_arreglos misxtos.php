<?php

    //los arreglod mixtos basicamnete tiene el indice y llaves 

    $arregloMixto = [
        "curso"=>"php 8",
        0 => "facultad autodidacta",
        "tipo" => "backend",
        1=> "progra web"

    ];
    echo $arregloMixto["curso"];
    echo $arregloMixto[1];
?>