<?php
include("cabecera.php");
include("bd.php");

if (isset($_GET["id"])) {
    $id_libros = $_GET["id"];
    $sentenciaSQL = $conexion->prepare("SELECT * FROM aprende_uml_publicaciones WHERE id = :id");
    $sentenciaSQL->bindParam(":id", $id_libros);
    $sentenciaSQL->execute();
    $Blogs = $sentenciaSQL->fetch(PDO::FETCH_ASSOC);
}
if (empty($Blogs)) {
    echo '<div class="container mt-4"><p>Publicación no encontrada.</p><a href="blogspublicados.php">Volver</a></div>';
    include("pie.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="detallesblogs.css">
</head>
<body>
    <div class="container">
        <div class="card">
        <div class="card-header">
        <div class="col-md-11 mx-auto">
                <h3 class="highlight-text text-left"><?php echo $Blogs["titulo"]; ?></h3>
                <h5 class="highlight-text text-left">Categoría</h5>
                <p class="text text-left"><?php echo $Blogs["categoria"]; ?></p>
            </div>
            </div>
            <div class="content-section">
                <img src="imagenes/<?php echo $Blogs["portada"]; ?>" alt="Imagen de portada" class="img-thumbnail">
            </div>
            <div class="col-md-11 animate-slide-center mx-auto">
    <div class="content-section">
        <p class="text-justify text">
            <?php
            echo nl2br(preg_replace('/<br\s*\/?>/i', '', (string)$Blogs["contenido"]));
            ?>
        </p>
    </div>
            <div class="card-header">
                <?php if (!empty($Blogs["video_url"])) { ?><a href="<?php echo $Blogs["video_url"]; ?>" target="_blank" class="btn btn-primary">Vídeo explicativo</a><?php } ?>
            </div>
            </div>
        </div>
    </div>
</body>
</html>


<?php include("pie.php"); ?>