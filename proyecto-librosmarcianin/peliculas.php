<?php include("verificacion.php");
include("cabecera.php");
include("bd.php");

$sentenciaSQL = $conexion->prepare("SELECT * FROM librosmarcianin_películas");
$sentenciaSQL->execute();
$listapelículas = $sentenciaSQL->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="row justify-content-center">
        <?php foreach($listapelículas as $películas) { ?>
        <div class="col-md-3">
            <div class="text-center card">
                <img class="card-img-top img-thumbnail" src="./img/<?php echo $películas["imagen"]; ?>" alt="">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $películas["nombre"]; ?></h5>
                    <h6 class="card-title">$<?php echo $películas["precio"]; ?></h6>
                    <a name="" id="" class="btn btn-primary" href="detalle_pelicula.php?id=<?php echo $películas["id"]; ?>" role="button">Ver más</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<link rel="stylesheet" href="css/pelispublicadas.css">

<?php include("pie.php") ?>