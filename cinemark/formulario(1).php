<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Película = $_POST['Película'];
    $Fechas = $_POST['Fechas'];
    $Horario = $_POST['Horario'];
    $Nombre = $_POST['Nombre'];
    $Correo = $_POST['Correo'];
    $Metodo_pago = $_POST['Metodo_pago'];
    $Numero_tarjeta = $_POST['Numero_tarjeta'];


    if (empty($Numero_targeta)) {
        $Numero_targeta = null; // Si no se selecciona tarjeta, guardar null
    }

    $query = "INSERT INTO cinemark_reservas (Pelicula, Fecha, Horario, Nombre, Correo, Metodo_pago, numero_tarjeta) 
              VALUES (:Pelicula, :Fechas, :Horario, :Nombre, :Correo, :Metodo_pago, :Numero_tarjeta)";

    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':Pelicula', $Película);
    $stmt->bindParam(':Fechas', $Fechas);
    $stmt->bindParam(':Horario', $Horario);
    $stmt->bindParam(':Nombre', $Nombre);
    $stmt->bindParam(':Correo', $Correo);
    $stmt->bindParam(':Metodo_pago', $Metodo_pago);
    $stmt->bindParam(':Numero_tarjeta', $Numero_tarjeta);

   

    if ($stmt->execute()) {
        echo '
        <script>
        alert("Reserva Realizada Correctamente");
        window.location = "./index.php";
        </script>';
    } else {
        echo '
        <script>
        alert("Reserva No Realizada");
        window.location = "./boletos.php";
        </script>';
    }
}
?>
