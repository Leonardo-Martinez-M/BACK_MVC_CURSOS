<?php

$arrayRutas = explode("/", $_SERVER['REQUEST_URI']);
// Eliminar elementos vacíos y reindexar
$arrayRutas = array_values(array_filter($arrayRutas));
//echo "<pre>"; print_r($arrayRutas); echo "</pre>";

// Inicializa una variable para almacenar los datos del cuerpo de la solicitud (para POST/PUT).
$datos = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Decodifica el JSON del cuerpo de la solicitud.
    $datos = json_decode(file_get_contents('php://input'), true);
}
 

if (isset($_GET["pagina"]) && is_numeric(($_GET['pagina']))) {
    $cursos = new ControladorCursos();
    $cursos->index($_GET["pagina"]);
}
#_______________________________________________________________________________
#                              CLIENTES CRUD
#_______________________________________________________________________________


// GET /clientes - Mostrar todos los clientes (sin paginación por defecto aquí)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($arrayRutas[1]) && $arrayRutas[1] === 'clientes' && !isset($arrayRutas[2])) {
    $controladorClientes = new ControladorClientes();
    $controladorClientes->index(null); // 'null' para indicar que no hay paginación específica en esta ruta.
    return;
}

// GET /clientes/{id} - Mostrar un cliente específico
else if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($arrayRutas[1]) && $arrayRutas[1] === 'clientes' && isset($arrayRutas[2])) {
    $id = intval($arrayRutas[2]);
    $controladorClientes = new ControladorClientes();
    $controladorClientes->show($id);
    return;
}

// POST /clientes - Crear un nuevo cliente
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($arrayRutas[1]) && $arrayRutas[1] === 'clientes') {
    if (empty($datos)) {
        echo json_encode(["status" => 400, "detalle" => "Datos de creación no recibidos."], true);
    } else {
        $controladorClientes = new ControladorClientes();
        $controladorClientes->create($datos);
    }
    return;
}

// PUT /clientes/{id} - Actualizar un cliente existente
else if ($_SERVER['REQUEST_METHOD'] === 'PUT' && isset($arrayRutas[1]) && $arrayRutas[1] === 'clientes' && isset($arrayRutas[2])) {
    $id = intval($arrayRutas[2]);
    if (empty($datos)) {
        echo json_encode(["status" => 400, "detalle" => "Datos de actualización no recibidos."], true);
    } else {
        $controladorClientes = new ControladorClientes();
        $controladorClientes->update($id, $datos);
    }
    return;
}

// DELETE /clientes/{id} - Eliminar un cliente existente
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($arrayRutas[1]) && $arrayRutas[1] === 'clientes' && isset($arrayRutas[2])) {
    $id = intval($arrayRutas[2]);
    $controladorClientes = new ControladorClientes();
    $controladorClientes->delete($id);
    return;
}

#_______________________________________________________________________________
#                              CURSOS CRUD
#_______________________________________________________________________________
// GET /cursos - Listar todos los cursos
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $arrayRutas[1] === 'cursos') {
    $controlador = new ControladorCursos();
    $controlador->index();
    return;
}

#Cursos CRUD
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($arrayRutas[1]) && $arrayRutas[1] === 'cursos') {

    $datos = json_decode(file_get_contents('php://input'), true);

    $controladorCursos = new ControladorCursos();
    $controladorCursos->create($datos);

    return;
}

#Cursos UPDATE
else if ($_SERVER['REQUEST_METHOD'] === 'PUT' && isset($arrayRutas[1]) && $arrayRutas[1] === 'cursos' && isset($arrayRutas[2])) {

    $id = intval($arrayRutas[2]);
    $datos = json_decode(file_get_contents('php://input'), true);

    if (empty($datos)) {
        echo json_encode(array(
            "status" => 400,
            "detalle" => "Datos de actualización no recibidos"
        ), true);
        return;
    }

    $controladorCursos = new ControladorCursos();
    $controladorCursos->update($id, $datos);

    return;
}

#Cursos DELETE
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($arrayRutas[1]) && $arrayRutas[1] === 'cursos' && isset($arrayRutas[2])) {
    $id = intval($arrayRutas[2]);
    $controladorCursos = new ControladorCursos();
    $controladorCursos->delete($id);
    return;
}

#Cursos CREATE
else if (isset($arrayRutas[1]) && $arrayRutas[1] == "cursos" && isset($arrayRutas[2])) {

    $id = intval($arrayRutas[2]);

    $cursos = new ControladorCursos();
    $cursos->show($id);
    return;
} else {
    if (count(array_filter($arrayRutas)) == 2) {
    }
}


#_______________________________________________________________________________
#                              METODOS DE PAGO CRUD
#_______________________________________________________________________________

// GET /metodos_pago - Listar métodos de pago
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($arrayRutas[1]) && $arrayRutas[1] === 'metodosPagos') {
    $controlador = new ControladorMetodosPagos();
    $controlador->index();
    return;
}

// POST /metodos_pago - Crear nuevo método de pago
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && $arrayRutas[1] === 'metodosPagos') {
    $controlador = new ControladorMetodosPagos();
    $controlador->create($datos);
    return;
}

// DELETE /metodos_pago/{id} - Eliminar un método de pago
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $arrayRutas[1] === 'metodosPagos' && isset($arrayRutas[2])) {
    $id = intval($arrayRutas[2]);
    $controlador = new ControladorMetodosPagos();
    $controlador->delete($id);
    return;
}


#_______________________________________________________________________________
#                              CLIENTES Y CURSOS CRUD
#_______________________________________________________________________________

// GET /clientes_cursos - Listar relaciones cliente-curso
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $arrayRutas[1] === 'clientesCursos') {
    $controlador = new ControladorClientesCursos();
    $controlador->index();
    return;
}

// POST /clientes_cursos - Crear una relación cliente-curso
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && $arrayRutas[1] === 'clientesCursos') {
    $controlador = new ControladorClientesCursos();
    $controlador->create($datos);
    return;
}

// DELETE /clientes_cursos/{id} - Eliminar una relación
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $arrayRutas[1] === 'clientesCursos' && isset($arrayRutas[2])) {
    $id = intval($arrayRutas[2]);
    $controlador = new ControladorClientesCursos();
    $controlador->delete($id);
    return;
}


#_______________________________________________________________________________
#  ------------------------- ORDENES DE CLIENTES CRUD ------------------------
#_______________________________________________________________________________


// GET /ordenes_cliente - Listar todas las órdenes
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $arrayRutas[1] === 'ordenesCliente') {
    $controlador = new ControladorOrdenesCliente();
    $controlador->index();
    return;
}

// POST /ordenes_cliente - Crear nueva orden
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && $arrayRutas[1] === 'ordenesCliente') {
    $controlador = new ControladorOrdenesCliente();
    $controlador->create($datos);
    return;
}

// DELETE /ordenes_cliente/{id} - Eliminar orden
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && $arrayRutas[1] === 'ordenesCliente' && isset($arrayRutas[2])) {
    $id = intval($arrayRutas[2]);
    $controlador = new ControladorOrdenesCliente();
    $controlador->delete($id);
    return;
}
