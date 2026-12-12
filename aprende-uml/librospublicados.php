<?php
include("cabecera.php");
include("bd.php");

$sentenciaSQL = $conexion->prepare("SELECT * FROM aprende_uml_libros");
$sentenciaSQL->execute();
$listaLibros = $sentenciaSQL->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="row">
        <?php foreach($listaLibros as $Libros) { ?>
        <div class="col-md-3 mb-4">
            <div class="text-center card">
                <img class="card-img-top img-thumbnail" src="libros/<?php echo $Libros["portada"]; ?>" alt="">
                <div class="card-body">
                    <h6 class="card-title"><?php echo $Libros["titulo"]; ?></h6>
                    <a name="" id="" class="btn btn-primary btn-block" href="detalles_libros.php?id=<?php echo $Libros["id"]; ?>" role="button">Ver más</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<link rel="stylesheet" href="adminuml.css">

<?php include("pie.php") ?>
