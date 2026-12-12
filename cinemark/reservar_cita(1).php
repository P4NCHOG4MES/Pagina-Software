<?php
require_once __DIR__ . '/../dsw_config.php';
// Incluye el archivo de conexión a la base de datos
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibe los datos del formulario
    $usuario_id = htmlspecialchars($_POST['usuario_id']);
    $pelicula_id = htmlspecialchars($_POST['pelicula_id']);
    $horario_id = htmlspecialchars($_POST['horario_id']);
    $asientos = htmlspecialchars($_POST['asientos']);
    $cantidad_pagar = htmlspecialchars($_POST['cantidad_pagar']);
    $metodo_pago = htmlspecialchars($_POST['metodo_pago']);

    // Validación simple
    if (!empty($usuario_id) && !empty($pelicula_id) && !empty($horario_id) && !empty($asientos) && !empty($cantidad_pagar) && !empty($metodo_pago)) {
        // Prepara la consulta SQL para insertar los datos
        $sql = "INSERT INTO cinemark_reservas (usuario_id, pelicula_id, horario_id, asientos, cantidad_pagar, metodo_pago)
                VALUES ('$usuario_id', '$pelicula_id', '$horario_id', '$asientos', '$cantidad_pagar', '$metodo_pago')";

        // Ejecuta la consulta y crea un script que me manda a la pagina principal 
        if (dsw_mysqli_query($conexion, $sql)) {
            echo '<script>
            alert("La reserva fue exitosa.");
            window.location.href = "index.php";
          </script>';
        } else {
            echo "Error: " . $sql . "<br>" . dsw_mysqli_error($conn);
        }
    } else {
        echo "Por favor, complete todos los campos.";
    }

    // Cierra la conexión
    dsw_mysqli_close($conexion);
}
?>
