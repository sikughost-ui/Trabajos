<?php
# Funciones del ejercicio (NO TOCAR)
function limpiar($campo) {
    $valor = '';
    if (isset($_POST[$campo]) && is_string($_POST[$campo])) {
        $valor = trim($_POST[$campo]);
    }
    return $valor;
}

function e($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

#--- Mis Funciones ---#

# Esta funcion recorre una cadena digito a digito y comprueba si es un numero o una cadena de texto
function sinDigitos($texto){

$longitud = strlen($texto);
$resultado = true;

    for ($posicion = 0; $posicion < $longitud; $posicion++) {
        $caracter = $texto[$posicion];
        if (ctype_digit($caracter)) {
            $resultado = false;
        }
    }
    return $resultado;
}

function sinPuntoYComa($texto){

$longitud = strlen($texto);
$resultado = true;

    for ($posicion = 0; $posicion < $longitud; $posicion++) {
        $caracter = $texto[$posicion];
        if($caracter === ";"){
            $resultado = false;
        }
    }
return $resultado;
}

function validarDNI($dni){

global $cadenaLetraDNI;

$dni = strtoupper($dni);
$resultado = true;
$resto= 0;

    if (strlen($dni) !== 9) {
        $resultado = false;
    }
    else {
        if ($dni[0] === 'X') {
            $dni[0] = '0';
        }
        elseif ($dni[0] === 'Y') {
            $dni[0] = '1';
        }
        elseif ($dni[0] === 'Z') {
            $dni[0] = '2';
        }
        
        $numeros = substr($dni, 0, 8);
        if (!ctype_digit($numeros)) {
            $resultado= false;
        }
        else {
            $resto = (int) $numeros % 23;
            $letraCorrecta = $cadenaLetraDNI[$resto];
            if ($dni[8]!== $letraCorrecta) {
                $resultado= false;
            }
        }
    }

return $resultado;
}
?>