<?php
    include 'conexion.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = htmlspecialchars($_POST['nombre']);
        $apellido = htmlspecialchars($_POST['apellido']);
        $correo = htmlspecialchars($_POST['correo']);

        // Validación simple
        if (!empty($nombre) && !empty($apellido) && !empty($correo)) {
            // Preparar la consulta SQL para insertar los datos
            $sql = "INSERT INTO cinemark_usuarios (nombre, apellido, correo) VALUES (?, ?, ?)";

            // Preparar la declaración
            if ($stmt = $conexion->prepare($sql)) {
                // Vincular los parámetros
                $stmt->bind_param("sss", $nombre, $apellido, $correo);

                // Ejecutar la consulta
                if ($stmt->execute()) {
                    // Redirigir a otra página después del éxito
                    header("Location: index.php");
                    exit();
                } else {
                    echo "<p>Error al guardar los datos.</p>";
                }

                // Cerrar la declaración
                $stmt->close();
            } else {
                echo "<p>Error al preparar la consulta.</p>";
            }

            // Cerrar la conexión
            $conexion->close();
        } else {
            echo "<p>Por favor, complete todos los campos.</p>";
        }
    }
?>
