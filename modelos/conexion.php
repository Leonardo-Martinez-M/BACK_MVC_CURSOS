//Archivo de la conexion
<?php
class Conexion
{
    static public function conectar()
    {
        $link = new PDO("mysql:host=localhost;dbname=api_rest", "root", "root");
        $link->exec("set names utf8"); // configuración de caracteres para PHP
        return $link;
    }
}
?>