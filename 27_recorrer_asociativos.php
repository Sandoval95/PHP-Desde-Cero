<?php

$persona = [
    "nombre" => "guadalupe",
    "edad" => "30",
    "ciudad" => "cdmx",
    "profecion" => "ing"
];
foreach ($persona as $key => $value) { 
    if(is_int($value))  {    
        echo "el entero es $value";
    }
  
}
?>