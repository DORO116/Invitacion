<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $telefono = "6182971311";

    $nombre = trim($_POST["nombre"]);
    $asistencia = $_POST["asistencia"];
    $personas = $_POST["personas"];

    if (!in_array($personas, ["1","2","3","4","5","6"])) {
        die("Cantidad de personas no válida");
    }

    $mensaje = "¡Hola! Confirmacion de asistencia al Bautizo de NOMBRE DEL BEBE.\n\n";
    $mensaje .= "Nombre: " . $nombre . "\n";
    $mensaje .= "Respuesta: " . $asistencia . "\n";
    $mensaje .= "Personas asistentes: " . $personas;

    $mensaje = urlencode($mensaje);
    $url = "https://wa.me/" . $telefono . 
        "?text=" . $mensaje;

    header("Location: " . $url);
    exit;
}
?>
