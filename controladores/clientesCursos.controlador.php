<?php
// Controlador para clientes_cursos
class ControladorClientesCursos
{

    public function index()
    {
        if (!$this->autenticarCliente())
            return;

        $result = ModeloClientesCursos::index("clientes_cursos");
        echo json_encode(["status" => 200, "detalle" => $result], true);
    }

    public function create($datos)
    {
        if (!$this->autenticarCliente())
            return;

        $nuevo = [
            "id_cliente" => $datos["id_cliente"],
            "id_curso" => $datos["id_curso"],
            "created_at" => date('Y-m-d H:i:s'),
            "updated_at" => date('Y-m-d H:i:s')
        ];

        $res = ModeloClientesCursos::create("clientes_cursos", $nuevo);
        echo json_encode([
            "status" => $res === "ok" ? 201 : 500,
            "detalle" => $res === "ok" ? "Asociación creada" : "Error al crear"
        ], true);
    }

    public function delete($id)
    {
        if (!$this->autenticarCliente())
            return;

        $res = ModeloClientesCursos::delete("clientes_cursos", $id);
        echo json_encode([
            "status" => $res === "ok" ? 200 : 500,
            "detalle" => $res === "ok" ? "Asociación eliminada" : "Error al eliminar"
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