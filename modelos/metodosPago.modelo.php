<?php
require_once "conexion.php";

class ModeloMetodosPago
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
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, descripcion, created_at, updated_at) VALUES (:nombre, :descripcion, :created_at, :updated_at)");

        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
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

    static public function show($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        try {
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        } finally {
            $stmt = null;
        }
    }

    static public function update($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET nombre = :nombre, descripcion = :descripcion, updated_at = :updated_at WHERE id = :id");

        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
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
        $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id = :id");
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
