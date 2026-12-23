<?php
include("cabecera.php");
include("bd.php");

if (isset($_GET["id"])) {
    $id_libros = $_GET["id"];
    $sentenciaSQL = $conexion->prepare("SELECT * FROM aprende_uml_libros WHERE id = :id");
    $sentenciaSQL->bindParam(":id", $id_libros);
    $sentenciaSQL->execute();
    $libros = $sentenciaSQL->fetch(PDO::FETCH_ASSOC);
}
if (empty($libros)) {
    echo '<div class="container mt-4"><p>Libro no encontrado.</p><a href="librospublicados.php">Volver</a></div>';
    include("pie.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="detalles.css">
<style>

.navbar {
    background-color: #007bff;
    height: 40px;
    padding: 0;
}

.navbar .nav-link {
    color: #fff !important;
    font-size: 14px;
}

.navbar-brand {
    font-size: 20px;
}

.navbar-toggler {
    padding: 0.25rem 0.5rem;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
}

body {
    font-family: 'Times New Roman', Times, serif, sans-serif;
    background-image: url(imgutil/1.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;
    background-attachment: fixed;
    margin: 0;
    padding: 0;
}

.container {
    text-align: justify;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    margin-bottom: 0;
}

.form-control {
    border-radius: 5px;
    padding: 10px;
    border: 1px solid #ccc;
}

.table {
    border-collapse: collapse;
    width: 100%;
}

.table th,
.table td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: left;
}

.img-thumbnail {
    border-radius: 10px;
    transition: transform 0.2s;
}

.img-thumbnail:hover {
    transform: scale(1.1);
}


</style>

</head>
<body>
<br>
<div class="container">
    <div class="row">
        <div class="col-md-12 animate-slide-right">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-4">
                            <img src="libros/<?php echo $libros["portada"]; ?>" alt="Imagen de portada" class="img-thumbnail">
                        </div>
                        <div class="col-md-8">
                            <h3 class="highlight-text"><?php echo $libros["titulo"]; ?></h3>
                            <h5 class="highlight-text">Descripción</h5>
                            <p class="text-justify text"><?php echo $libros["descripcion"]; ?></p>
                            <h5 class="highlight-text">Fecha de publicación</h5>
                            <p class="text"><?php echo $libros["fecha"]; ?></p>
                            <h5 class="highlight-text">Categoría</h5>
                            <p class="text"><?php echo $libros["categoria"]; ?></p>
                            <?php if (is_file(__DIR__ . '/pdf/' . $libros['pdf'])) { ?><a class="btn btn-success animate-fade-in" href="pdf/<?php echo rawurlencode($libros['pdf']); ?>" target="_blank" role="button">Leer</a><?php } else { ?><p class="text">PDF no disponible.</p><?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("pie.php"); ?>
