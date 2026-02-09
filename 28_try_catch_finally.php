<?php

    //es una estructura e control de errrores 
    //permite ejecutar codigo que puede fallar 
    //captura y maneja errores sin romper el programa 
    //finally es opcinal pero recomendado 

try {
    $a = 10;
    $b = 0;
    if($b ==0){
        throw new Exception("no se puede dividir entre cero");
    }

    echo $a /$b;
}catch (Exception $th)  {
    echo $th ->getMessage();
}finally {
    echo "operacion finalizada!!";
}

echo "<hr>";
//validacion de email, este puede venir por formulario html
try {
    $email = "correo.com";
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {    
        throw new Exception("el correo no es valido");
    }
    echo "correo valido $email";
}catch (\throwable $th) {
    echo "error" . $th -> getMessage(); 
    //throw $th;
    }
