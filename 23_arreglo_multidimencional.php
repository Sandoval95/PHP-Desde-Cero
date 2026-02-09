<?php

//arreglo mutimencional 
//es un arreglo que contine arrglos como elementos 

#arrelo bidimencional 
$estudiantes = [
    ["juan", "24","ing"],
    ["mari", "33","medico"]
];

echo $estudiantes[0][0]; //juan 
echo "<br>";
echo $estudiantes[1][2]; //profesion

//arreglo multidimencional asociativo 

$productos = [
    "laptop" => [
        "marca" => "hp",
        "precio" => 600,
        "stock" => 7
    ],
    "mouse"=> [
         "marca" => "logitech",
        "precio" => 430,
        "stock" => 4
        ]
    ];
    echo "<hr>";
    //adquieri el precio de la laptop
    echo $productos["laptop"]["precio"];

?>