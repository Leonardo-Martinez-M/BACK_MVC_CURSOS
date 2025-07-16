//Archivo que interactua con la base de datos, especificamente con la tabla de cursos
<?php

require_once "conexion.php";

class ModeloCursos
{
    static public function index($tabla1, $tabla2, $cantidad = null, $desde = 0)
    { // $desde y $cantidad con valores por defecto
        $stmt = null; // Inicializar $stmt

        if ($cantidad !== null) { // Usar !== null para asegurar que se distingue de 0
            $stmt = Conexion::conectar()->prepare("SELECT $tabla1.id, $tabla1.titulo, $tabla1.descripcion, $tabla1.instructor, $tabla1.imagen, $tabla1.precio, $tabla1.id_creador, $tabla2.nombre, $tabla2.apellido FROM $tabla1 INNER JOIN $tabla2 ON $tabla1.id_creador = $tabla2.id LIMIT :desde, :cantidad");
            $stmt->bindParam(":desde", $desde, PDO::PARAM_INT);
            $stmt->bindParam(":cantidad", $cantidad, PDO::PARAM_INT);
        } else {
            $stmt = Conexion::conectar()->prepare("SELECT $tabla1.id, $tabla1.titulo, $tabla1.descripcion, $tabla1.instructor, $tabla1.imagen, $tabla1.precio, $tabla1.id_creador, $tabla2.nombre, $tabla2.apellido FROM $tabla1 INNER JOIN $tabla2 ON $tabla1.id_creador = $tabla2.id");
        }

        try {
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_CLASS); // <-- ¡CORRECCIÓN! Retornar los resultados
        } catch (PDOException $e) {
            // Manejo de errores: loggear el error, no imprimirlo directamente en una API
            // error_log("Error en ModeloCursos::index: " . $e->getMessage()); 
            return []; // Retorna un array vacío o null en caso de error
        } finally {
            // No hay close() para PDOStatement. Simplemente liberamos la variable.
            $stmt = null;
        }
    }

    static public function create($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(titulo, descripcion, instructor, imagen, precio, id_creador, created_at, updated_at) VALUES (:titulo, :descripcion, :instructor, :imagen, :precio, :id_creador, :created_at, :updated_at)");

        $stmt->bindParam(":titulo", $datos["titulo"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":instructor", $datos["instructor"], PDO::PARAM_STR);
        $stmt->bindParam(":imagen", $datos["imagen"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
        $stmt->bindParam(":id_creador", $datos["id_creador"], PDO::PARAM_INT); // ID suele ser INT
        $stmt->bindParam(":created_at", $datos["created_at"], PDO::PARAM_STR);
        $stmt->bindParam(":updated_at", $datos["updated_at"], PDO::PARAM_STR);

        try {
            if ($stmt->execute()) {
                return "ok";
            } else {
                // Si execute() falla, errorInfo() del stmt actual
                // error_log("Error en ModeloCursos::create: " . implode(" - ", $stmt->errorInfo()));
                return "error"; // Retornar un string de error genérico
            }
        } catch (PDOException $e) {
            // error_log("Excepción en ModeloCursos::create: " . $e->getMessage());
            return "error";
        } finally {
            $stmt = null;
        }
    }

    static public function show($tabla1, $tabla2, $id)
    {
        // Consulta corregida para seleccionar columnas y WHERE por ID
        $stmt = Conexion::conectar()->prepare("SELECT $tabla1.id, $tabla1.titulo, $tabla1.descripcion, $tabla1.instructor, $tabla1.imagen, $tabla1.precio, $tabla1.id_creador, $tabla2.nombre, $tabla2.apellido FROM $tabla1 INNER JOIN $tabla2 ON $tabla1.id_creador = $tabla2.id WHERE $tabla1.id = :id");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT); // <-- ¡CORRECCIÓN! bindParam para el ID

        try {
            $stmt->execute(); // <-- ¡CORRECCIÓN! Ejecutar la consulta
            return $stmt->fetchAll(PDO::FETCH_CLASS); // Puedes usar fetch(PDO::FETCH_CLASS) si esperas solo un registro
        } catch (PDOException $e) {
            // error_log("Error en ModeloCursos::show: " . $e->getMessage());
            return []; // Retorna un array vacío o null
        } finally {
            $stmt = null;
        }
    }

    static public function update($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET titulo=:titulo, descripcion=:descripcion, instructor=:instructor, imagen=:imagen, precio=:precio, updated_at=:updated_at WHERE id=:id");

        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT); // ID como INT
        $stmt->bindParam(":titulo", $datos["titulo"], PDO::PARAM_STR);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":instructor", $datos["instructor"], PDO::PARAM_STR);
        $stmt->bindParam(":imagen", $datos["imagen"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_STR);
        $stmt->bindParam(":updated_at", $datos["updated_at"], PDO::PARAM_STR);

        try {
            if ($stmt->execute()) {
                return "ok";
            } else {
                // error_log("Error en ModeloCursos::update: " . implode(" - ", $stmt->errorInfo()));
                return "error";
            }
        } catch (PDOException $e) {
            // error_log("Excepción en ModeloCursos::update: " . $e->getMessage());
            return "error";
        } finally {
            $stmt = null;
        }
    }

    static public function delete($tabla, $id)
    {
        $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        try {
            if ($stmt->execute()) {
                return "ok";
            } else {
                // error_log("Error en ModeloCursos::delete: " . implode(" - ", $stmt->errorInfo()));
                return "error";
            }
        } catch (PDOException $e) {
            // error_log("Excepción en ModeloCursos::delete: " . $e->getMessage());
            return "error";
        } finally {
            $stmt = null;
        }
    }
}
?>