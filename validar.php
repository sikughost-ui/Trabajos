<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    include 'candidatura.html';
    exit;
}
include 'funciones1.php';

/* Este array no se puede modificar y todas las validaciones de sector deben utilizarlo */
$sectores = [
    "alumnos"    => ["1ESO", "2ESO", "3ESO", "4ESO", "1BACH", "2BACH"],
    "profesores" => ["informatica", "matematicas", "lengua", "idiomas", "ciencias"],
    "padres"     => []
];
/* Esta cadena no se puede modificar y todas las validaciones letra de DNI y NIE deben utilizarla */

$cadenaLetraDNI="TRWAGMYFPDXBNJZSQVHLCKE";


#nombre, dni, sector y detalle. Son los datos que extraemos del html

/* en el ejercicio debe aparecer un listado o texto con todos los errores si hay seguidos*/



$nombre= limpiar('nombre');
$dni= limpiar('dni');
$sector= limpiar('sector');
$detalle= limpiar('detalle');

$errores= '';


if ($nombre === '') {
    $errores = $errores."El nombre es obligatorio.";
    }
else {
    if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 40) {
        $errores = $errores."El nombre «".$nombre."» no tiene entre 2 y 40 caracteres.";
    }
    else {
        if (!sinDigitos($nombre)) {
            $errores = $errores. "El nombre «".$nombre."» contiene dígitos.";
        }
        else {
            if (!sinPuntoYComa($nombre)) {
            $errores = $errores. "El nombre «".$nombre."» contiene el carácter punto y coma.";
            }
            else {
                # Todo va bien tranqui ;D el codigo se ejecuta sin problemas
            }
        }
    }
}

if ($dni === '') {
    $errores = $errores."El DNI/NIE es obligatorio.";
    }
else {
    if (!validarDNI($dni)) {
        $errores= $errores."El DNI/NIE «".$dni."» no es correcto.";
    }
}
echo e($errores);

?>  