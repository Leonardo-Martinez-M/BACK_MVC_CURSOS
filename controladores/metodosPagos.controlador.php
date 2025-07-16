<?php
// Controlador para métodos de pago
class ControladorMetodosPagos
{

    public function index()
    {
        if (!$this->autenticarCliente())
            return;

        $metodos = ModeloMetodosPago::index("metodos_pago");
        echo json_encode([
            "status" => 200,
            "total_registros" => count($metodos),
            "detalle" => $metodos
        ], true);
    }

    public function create($datos)
    {
        if (!$this->autenticarCliente())
            return;

        if (empty($datos["nombre"])) {
            echo json_encode(["status" => 400, "detalle" => "Campo 'nombre' requerido"], true);
            return;
        }

        $nuevoMetodo = [
            "nombre" => $datos["nombre"],
            "descripcion" => $datos["descripcion"] ?? null,
            "created_at" => date('Y-m-d H:i:s'),
            "updated_at" => date('Y-m-d H:i:s')
        ];

        $res = ModeloMetodosPago::create("metodos_pago", $nuevoMetodo);
        echo json_encode([
            "status" => $res === "ok" ? 201 : 500,
            "detalle" => $res === "ok" ? "Método creado exitosamente" : "Error al crear"
        ], true);
    }

    public function delete($id)
    {
        if (!$this->autenticarCliente())
            return;

        $res = ModeloMetodosPago::delete("metodos_pago", $id);
        echo json_encode([
            "status" => $res === "ok" ? 200 : 500,
            "detalle" => $res === "ok" ? "Método eliminado exitosamente" : "Error al eliminar"
        ], true);
    }

    private function autenticarCliente()
    {
        if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])) {
            echo json_encode(["status" => 401, "detalle" => "No autorizado: credenciales faltantes"], true);
            return false;
        }
        return true;
    }
}
?>