<?php
// Incluir los archivos necesarios
include("cabeceraadmin.php");
include("bd.php");

// Inicializar variables con valores predeterminados o de entrada
$txtID = (isset($_POST["txtID"])) ? $_POST["txtID"] : "";
$txtTitulo = (isset($_POST["txtTitulo"])) ? $_POST["txtTitulo"] : "";
$txtContenido = (isset($_POST["txtContenido"])) ? $_POST["txtContenido"] : "";
$txtPortada = (isset($_FILES["txtPortada"]["name"])) ? $_FILES["txtPortada"]["name"] : "";
$txtCategoria = (isset($_POST["txtCategoria"])) ? $_POST["txtCategoria"] : "";
$txtVideoURL = (isset($_POST["txtVideoURL"])) ? $_POST["txtVideoURL"] : "";

$accion = (isset($_POST["accion"])) ? $_POST["accion"] : "";
$agregandoNuevo = ($accion == "Agregar");
$listaPublicaciones = array();

// Manejo de acciones
switch ($accion) {
    case "Modificar":
        // Actualizar una publicación existente
        if (isset($_POST["txtID"]) && !empty($_POST["txtID"])) {
            $txtID = $_POST["txtID"];
            
            // Preparar la consulta SQL para actualizar
            $q = $conexion->prepare("SELECT * FROM aprende_uml_publicaciones WHERE id=?"); $q->execute([$txtID]); $prev = $q->fetch(PDO::FETCH_ASSOC);
if ($txtPortada === "") $txtPortada = $prev["portada"] ?? "";
$sentenciaSQL = $conexion->prepare("UPDATE aprende_uml_publicaciones SET titulo=:titulo, contenido=:contenido, portada=:portada, categoria=:categoria, video_url=:video_url WHERE id=:id");
            $sentenciaSQL->bindParam(":id", $txtID);
            $sentenciaSQL->bindParam(":titulo", $txtTitulo);
            $sentenciaSQL->bindParam(":contenido", $txtContenido);
            $sentenciaSQL->bindParam(":portada", $txtPortada);
            $sentenciaSQL->bindParam(":categoria", $txtCategoria);
            $sentenciaSQL->bindParam(":video_url", $txtVideoURL);

            // Manejo de la imagen de portada
            if ($_FILES["txtPortada"]["name"] != "") {
                $fecha = new DateTime();
                $nombreArchivoPortada = $fecha->getTimestamp() . "_" . $_FILES["txtPortada"]["name"];
                $tmpPortada = $_FILES["txtPortada"]["tmp_name"];
                move_uploaded_file($tmpPortada, "imagenes/" . $nombreArchivoPortada);
                $sentenciaSQL->bindParam(":portada", $nombreArchivoPortada);
                
                // Eliminar la portada anterior si existe
                if (isset($portada["portada"]) && ($portada["portada"] != "imagen.jpg")) {
                    if (file_exists("imagenes/" . $portada["portada"])) {
                        unlink("imagenes/" . $portada["portada"]);
                    }
                }
            }

            // Ejecutar la consulta
            if ($sentenciaSQL->execute()) {
                header("Location: adminpublicaciones.php");
            } else {
                echo "Error al modificar la publicación.";
            }
        } else {
            echo "ID de publicación no válido.";
        }
        break;

    case "Agregar":
        // Agregar una nueva publicación
        $sentenciaSQL = $conexion->prepare("INSERT INTO aprende_uml_publicaciones (titulo, contenido, portada, categoria, video_url) VALUES (:titulo, :contenido, :portada, :categoria, :video_url)");
        $sentenciaSQL->bindParam(":titulo", $txtTitulo);
        $sentenciaSQL->bindParam(":contenido", $txtContenido);
        $sentenciaSQL->bindParam(":portada", $txtPortada);
        $sentenciaSQL->bindParam(":categoria", $txtCategoria);
        $sentenciaSQL->bindParam(":video_url", $txtVideoURL);

        // Manejo de la imagen de portada
        if ($_FILES["txtPortada"]["name"] != "") {
            $fecha = new DateTime();
            $nombreArchivoPortada = $fecha->getTimestamp() . "_" . $_FILES["txtPortada"]["name"];
            $tmpPortada = $_FILES["txtPortada"]["tmp_name"];
            move_uploaded_file($tmpPortada, "imagenes/" . $nombreArchivoPortada);
            $sentenciaSQL->bindParam(":portada", $nombreArchivoPortada);
        } else {
            $sentenciaSQL->bindValue(":portada", "default.jpg");
        }

        // Ejecutar la consulta
        $sentenciaSQL->execute();

        header("Location: adminpublicaciones.php");
        break;

    case "Seleccionar":
        // Seleccionar una publicación para editar
        if (isset($_POST["txtID"]) && !empty($_POST["txtID"])) {
            $txtID = $_POST["txtID"];
            
            // Consulta SQL para obtener los datos de la publicación seleccionada
            $sentenciaSQL = $conexion->prepare("SELECT * FROM aprende_uml_publicaciones WHERE id=:id");
            $sentenciaSQL->bindParam(":id", $txtID);
            $sentenciaSQL->execute();
            $publicacionSeleccionada = $sentenciaSQL->fetch(PDO::FETCH_ASSOC);

            // Asignar los valores a las variables de edición
            $txtTitulo = $publicacionSeleccionada["titulo"];
            $txtContenido = $publicacionSeleccionada["contenido"];
            $txtPortada = $publicacionSeleccionada["portada"];
            $txtCategoria = $publicacionSeleccionada["categoria"];
            $txtVideoURL = $publicacionSeleccionada["video_url"];
        } else {
            echo "ID de publicación no válido.";
        }
        break;

    case "Borrar":
        // Eliminar una publicación
        if (isset($_POST["txtID"]) && !empty($_POST["txtID"])) {
            $txtID = $_POST["txtID"];
            
            // Consulta SQL para borrar la publicación
            $sentenciaSQL = $conexion->prepare("DELETE FROM aprende_uml_publicaciones WHERE id=:id");
            $sentenciaSQL->bindParam(":id", $txtID);

            // Ejecutar la consulta
            if ($sentenciaSQL->execute()) {
                header("Location: adminpublicaciones.php");
            } else {
                echo "Error al borrar la publicación.";
            }
        } else {
            echo "ID de publicación no válido.";
        }
        break;
}

// Consulta SQL para obtener la lista de publicaciones
$sentenciaSQLPublicaciones = $conexion->prepare("SELECT * FROM aprende_uml_publicaciones");
$sentenciaSQLPublicaciones->execute();
$listaPublicaciones = $sentenciaSQLPublicaciones->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                Datos de la Publicación
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="txtID">ID:</label>
                        <input type="text" readonly class="form-control" value="<?php echo htmlspecialchars((string)$txtID); ?>" name="txtID" id="txtID" placeholder="ID">
                        <input type="hidden" name="txtIDOriginal" value="<?php echo htmlspecialchars((string)$txtID); ?>">
                    </div>
                    <div class="form-group">
                        <label for="txtTitulo">Título:</label>
                        <input type="text" required class="form-control" value="<?php echo htmlspecialchars((string)$txtTitulo); ?>" name="txtTitulo" id="txtTitulo" placeholder="Título de la publicación">
                    </div>
                    <div class="form-group">
                        <label for="txtVideoURL">URL de Vídeo:</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars((string)$txtVideoURL); ?>" name="txtVideoURL" id="txtVideoURL" placeholder="URL del vídeo">
                    </div>
                    <div class="form-group">
                        <label for="txtContenido">Contenido:</label>
                        <textarea type="text" required class="form-control" name="txtContenido" id="txtContenido" rows="6"><?php echo htmlspecialchars(preg_replace('/<br\s*\/?>/i', '', (string)$txtContenido)); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="txtPortada">Portada:</label>
                        <?php if ($txtPortada != "") { ?>
                            <img class="img-thumbnail rounded" src="imagenes/<?php echo $txtPortada; ?>" width="100" alt="">
                        <?php } ?>
                        <input type="file" class="form-control" name="txtPortada" id="txtPortada" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label for="txtCategoria">Categoría:</label>
                        <select class="form-control" name="txtCategoria" id="txtCategoria">
                            <?php
                            $sentenciaSQLCategorias = $conexion->prepare("SELECT categoria FROM aprende_uml_categoria");
                            $sentenciaSQLCategorias->execute();
                            $categorias = $sentenciaSQLCategorias->fetchAll(PDO::FETCH_COLUMN);

                            foreach ($categorias as $categoria) {
                                $selected = ($txtCategoria === $categoria) ? 'selected' : '';
                                echo "<option value='$categoria' $selected>$categoria</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="btn-group" role="group" aria-label="">
                        <button type="submit" name="accion" <?php echo ($accion == "Seleccionar") ? "disabled" : ""; ?> value="Agregar" class="btn btn-success">Agregar</button>
                        <button type="submit" name="accion" <?php echo ($accion != "Seleccionar") ? "disabled" : ""; ?> value="Modificar" class="btn btn-warning">Modificar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
            Publicaciones Publicadas
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Contenido</th>
                        <th>Portada</th>
                        <th>Categoría</th>
                        <th>URL de Vídeo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaPublicaciones as $publicacion) { ?>
                        <tr>
                            <td><?php echo $publicacion["id"]; ?></td>
                            <td><?php echo $publicacion["titulo"]; ?></td>
                            <td><?php echo nl2br(preg_replace('/<br\s*\/?>/i', '', (string)$publicacion["contenido"])); ?></td>
                            <td>
                                <img src="imagenes/<?php echo $publicacion["portada"]; ?>" width="80" alt="">
                            </td>
                            <td><?php echo $publicacion["categoria"]; ?></td>
                            <td>
                                <?php if ($publicacion["video_url"] != "") { ?>
                                    <a href="<?php echo $publicacion["video_url"]; ?>" target="_blank">Ver Vídeo</a>
                                <?php } ?>
                            </td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="txtID" value="<?php echo $publicacion["id"]; ?>"/>
                                    <input type="submit" name="accion" value="Seleccionar" class="btn btn-primary btn-sm"/>
                                    <input type="submit" name="accion" value="Borrar" class="btn btn-danger btn-sm"/>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<link rel="stylesheet" href="adminuml.css">
<?php include("pie.php"); ?>