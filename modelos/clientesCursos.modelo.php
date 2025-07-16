<?php
require_once "conexion.php";

class ModeloClientesCursos
{
    static public function index($tabla)
    {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");

        try {
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_CLASS);
        } catch (PDOException $e) {
            return [];
        } finally {
            $stmt = null;
        }
    }

    static public function create($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(id_cliente, id_curso, created_at, updated_at) VALUES (:id_cliente, :id_curso, :created_at, :updated_at)");

        $stmt->bindParam(":id_cliente", $datos["id_cliente"], PDO::PARAM_INT);
        $stmt->bindParam(":id_curso", $datos["id_curso"], PDO::PARAM_INT);
        $stmt->bindParam(":created_at", $datos["created_at"], PDO::PARAM_STR);
        $stmt->bindParam(":updated_at", $datos["updated_at"], PDO::PARAM_STR);

        try {
            return $stmt->execute() ? "ok" : "error";
        } catch (PDOException $e) {
            return "error";
        } finally {
            $stmt = null;
        }
    }

    static public function delete($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id_clientes_cursos = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        try {
            return $stmt->execute() ? "ok" : "error";
        } catch (PDOException $e) {
            return "error";
        } finally {
            $stmt = null;
        }
    }
}
?>
