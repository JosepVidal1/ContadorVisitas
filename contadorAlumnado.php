<?php
date_default_timezone_set('Europe/Madrid');

$fecha=date("d/m/Y H:i:s");

//función isset se usa para verificar si una variable está definida y su
//valor no es NULL. La función isset devuelve true si la variable está
//definida y no es nula
if(isset($_COOKIE["visita"])){

    //aquí va el código se debéis de programar
    // ① Llegir la cookie
    $valor = $_COOKIE["visita"];

    // ② Tallar-la per la ratlleta
    $parts = explode("|", $valor);

    // ③ Sumar 1 al número de visites
    $visites = $parts[0] + 1;

    // ⑤ Guardar la cookie nova (número nou | data d'ara)
    setcookie("visita", $visites . "|" . $fecha);

    //  ④ Mostrar el missatge
    print "<h2> Hola de nou, és la visita número: $visites .</h2>";
    print "<h2> La data actual de l'última visita és: $fecha</h2>";
    
}else{
    print "<h2> Hola, aquesta és la primera vegada que entres en aquesta pàgina. </h2>";
    setcookie("visita","1|" . $fecha);
}

?>