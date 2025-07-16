<?php
// Controlador para ordenes_cliente
class ControladorOrdenesCliente
{

    public function index()
    {
        if (!$this->autenticarCliente())
            return;

        $res = ModeloOrdenesCliente::index("ordenes_cliente");
        echo json_encode(["status" => 200, "detalle" => $res], true);
    }

    public function create($datos)
    {
        if (!$this->autenticarCliente())
            return;

        $nuevo = [
            "id_clientes_cursos" => $datos["id_clientes_cursos"],
            "id_metodo_pago" => $datos["id_metodo_pago"],
            "total" => $datos["total"],
            "created_at" => date('Y-m-d H:i:s'),
            "updated_at" => date('Y-m-d H:i:s')
        ];

        $res = ModeloOrdenesCliente::create("ordenes_cliente", $nuevo);
        echo json_encode([
            "status" => $res === "ok" ? 201 : 500,
            "detalle" => $res === "ok" ? "Orden registrada" : "Error al guardar"
        ], true);
    }

    public function delete($id)
    {
        if (!$this->autenticarCliente())
            return;

        $res = ModeloOrdenesCliente::delete("ordenes_cliente", $id);
        echo json_encode([
            "status" => $res === "ok" ? 200 : 500,
            "detalle" => $res === "ok" ? "Orden eliminada" : "Error al eliminar"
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