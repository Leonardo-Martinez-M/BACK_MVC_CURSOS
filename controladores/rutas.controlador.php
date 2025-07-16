//Controlador que proporciona todas las rutas.
<?php
class ControladorRutas
{
    // Esto define una clase llamada 'ControladorRutas'.

    public function inicio()
    {

        include(__DIR__ . '/../rutas/rutas.php');
        // La función 'include()' se utiliza para insertar (incluir) el contenido
        // __DIR__ es una "constante mágica" representa el directorio del archivo actual 
        // (donde se encuentra ControladorRutas.php).
    }
}
?>