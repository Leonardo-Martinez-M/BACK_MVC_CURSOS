<?php
header("Access-Control-Allow-Origin: http://localhost:5173"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Max-Age: 86400"); // 24 horas

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204); // Responde con "No Content"
    exit(); // Termina la ejecución aquí para las solicitudes OPTIONS
}

require_once "controladores/rutas.controlador.php";
require_once "controladores/cursos.controlador.php";
require_once "controladores/clientes.controlador.php";
require_once "controladores/metodosPagos.controlador.php";
require_once "controladores/ordenesCliente.controlador.php";
require_once "controladores/clientesCursos.controlador.php";

require_once "modelos/clientes.modelo.php";
require_once "modelos/cursos.modelo.php";
require_once "modelos/clientesCursos.modelo.php";
require_once "modelos/metodosPago.modelo.php";
require_once "modelos/ordenesCliente.modelo.php";


$rutas = new ControladorRutas();
$rutas->inicio();

?>