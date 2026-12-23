<?php
include("cabeceraadmin.php");
include("bd.php");

$txtID = (isset($_POST["txtID"])) ? $_POST["txtID"] : "";
$txtTitulo = (isset($_POST["txtTitulo"])) ? $_POST["txtTitulo"] : "";
$txtDescripcion = (isset($_POST["txtDescripcion"])) ? $_POST["txtDescripcion"] : "";
$txtFecha = (isset($_POST["txtFecha"])) ? $_POST["txtFecha"] : "";
$txtPortada = (isset($_FILES["txtPortada"]["name"])) ? $_FILES["txtPortada"]["name"] : "";
$txtPDF = (isset($_FILES["txtPDF"]["name"])) ? $_FILES["txtPDF"]["name"] : "";
$txtCategoria = (isset($_POST["txtCategoria"])) ? $_POST["txtCategoria"] : "";
$txtAutor = (isset($_POST["txtAutor"])) ? $_POST["txtAutor"] : "";

$accion = (isset($_POST["accion"])) ? $_POST["accion"] : "";
$agregandoNuevo = ($accion == "Agregar");

switch ($accion) {
        case "Modificar":
            if (isset($_POST["txtID"]) && !empty($_POST["txtID"])) {
                $txtID = $_POST["txtID"];
        
                $sentenciaSQL = $conexion->prepare("SELECT portada, pdf FROM aprende_uml_libros WHERE id=:id");
                $sentenciaSQL->bindParam(":id", $txtID);
                $sentenciaSQL->execute();
                $libro = $sentenciaSQL->fetch(PDO::FETCH_ASSOC);
        
                $q = $conexion->prepare("SELECT * FROM aprende_uml_libros WHERE id=?"); $q->execute([$txtID]); $prev = $q->fetch(PDO::FETCH_ASSOC);
if ($txtPortada === "") $txtPortada = $prev["portada"] ?? "";
if ($txtPDF === "") $txtPDF = $prev["pdf"] ?? "";
$sentenciaSQL = $conexion->prepare("UPDATE aprende_uml_libros SET titulo=:titulo, descripcion=:descripcion, fecha=:fecha, portada=:portada, pdf=:pdf, categoria=:categoria, autor=:autor WHERE id=:id");
                $sentenciaSQL->bindParam(":id", $txtID);
                $sentenciaSQL->bindParam(":titulo", $txtTitulo);
                $sentenciaSQL->bindParam(":descripcion", $txtDescripcion);
                $sentenciaSQL->bindParam(":fecha", $txtFecha);
                $sentenciaSQL->bindParam(":portada", $txtPortada);
                $sentenciaSQL->bindParam(":pdf", $txtPDF);
                $sentenciaSQL->bindParam(":categoria", $txtCategoria);
                $sentenciaSQL->bindParam(":autor", $txtAutor);
        
                if ($_FILES["txtPortada"]["name"] != "") {
                    $fecha = new DateTime();
                    $nombreArchivoPortada = $fecha->getTimestamp() . "_" . $_FILES["txtPortada"]["name"];
                    $tmpPortada = $_FILES["txtPortada"]["tmp_name"];
                    move_uploaded_file($tmpPortada, "libros/" . $nombreArchivoPortada);
                    $sentenciaSQL->bindParam(":portada", $nombreArchivoPortada);
        
                    if (isset($libro["portada"]) && ($libro["portada"] != "imagen.jpg")) {
                        if (file_exists("libros/" . $libro["portada"])) {
                            unlink("libros/" . $libro["portada"]);
                        }
                    }
                }
        
                if ($_FILES["txtPDF"]["name"] != "") {
                    $fecha = new DateTime();
                    $nombreArchivoPDF = $fecha->getTimestamp() . "_" . $_FILES["txtPDF"]["name"];
                    $tmpPDF = $_FILES["txtPDF"]["tmp_name"];
                    move_uploaded_file($tmpPDF, "pdf/" . $nombreArchivoPDF);
                    $sentenciaSQL->bindParam(":pdf", $nombreArchivoPDF);
        
                    if (isset($libro["pdf"]) && ($libro["pdf"] != "libro.pdf")) {
                        if (file_exists("pdf/" . $libro["pdf"])) {
                            unlink("pdf/" . $libro["pdf"]);
                        }
                    }
                }
        
                if ($sentenciaSQL->execute()) {
                    header("Location: adminlibros.php");
                } else {
                    echo "Error al modificar el libro.";
                }
            } else {
                echo "ID de libro no válido.";
            }
            break;

    case "Agregar":
        $sentenciaSQL = $conexion->prepare("INSERT INTO aprende_uml_libros (titulo, descripcion, fecha, portada, pdf, categoria, autor) VALUES (:titulo, :descripcion, :fecha, :portada, :pdf, :categoria, :autor)");
        $sentenciaSQL->bindParam(":titulo", $txtTitulo);
        $sentenciaSQL->bindParam(":descripcion", $txtDescripcion);
        $sentenciaSQL->bindParam(":fecha", $txtFecha);
        $sentenciaSQL->bindParam(":portada", $txtPortada);
        $sentenciaSQL->bindParam(":pdf", $txtPDF);
        $sentenciaSQL->bindParam(":categoria", $txtCategoria);
        $sentenciaSQL->bindParam(":autor", $txtAutor);

        if ($_FILES["txtPortada"]["name"] != "") {
            $fecha = new DateTime();
            $nombreArchivoPortada = $fecha->getTimestamp() . "_" . $_FILES["txtPortada"]["name"];
            $tmpPortada = $_FILES["txtPortada"]["tmp_name"];
            move_uploaded_file($tmpPortada, "libros/" . $nombreArchivoPortada);
            $sentenciaSQL->bindParam(":portada", $nombreArchivoPortada);
        } else {
            $sentenciaSQL->bindValue(":portada", "imagen.jpg");
        }

        if ($_FILES["txtPDF"]["name"] != "") {
            $fecha = new DateTime();
            $nombreArchivoPDF = $fecha->getTimestamp() . "_" . $_FILES["txtPDF"]["name"];
            $tmpPDF = $_FILES["txtPDF"]["tmp_name"];
            move_uploaded_file($tmpPDF, "pdf/" . $nombreArchivoPDF);
            $sentenciaSQL->bindParam(":pdf", $nombreArchivoPDF);
        } else {
            $sentenciaSQL->bindValue(":pdf", "libro.pdf");
        }

        $sentenciaSQL->execute();

        header("Location: adminlibros.php");
        break;

        case "Seleccionar":
            if (isset($_POST["txtID"]) && !empty($_POST["txtID"])) {
                $txtID = $_POST["txtID"];
        
                $sentenciaSQL = $conexion->prepare("SELECT * FROM aprende_uml_libros WHERE id=:id");
                $sentenciaSQL->bindParam(":id", $txtID);
                $sentenciaSQL->execute();
                $libroSeleccionado = $sentenciaSQL->fetch(PDO::FETCH_ASSOC);
        
                $txtTitulo = $libroSeleccionado["titulo"];
                $txtDescripcion = $libroSeleccionado["descripcion"];
                $txtFecha = $libroSeleccionado["fecha"];
                $txtPortada = $libroSeleccionado["portada"];
                $txtPDF = $libroSeleccionado["pdf"];
                $txtCategoria = $libroSeleccionado["categoria"];
                $txtAutor = $libroSeleccionado["autor"];
            } else {
                echo "ID de libro no válido.";
            }
            break;        

        case "Borrar":
            if (isset($_POST["txtID"]) && !empty($_POST["txtID"])) {
                $txtID = $_POST["txtID"];
        
                $sentenciaSQL = $conexion->prepare("SELECT portada, pdf FROM aprende_uml_libros WHERE id=:id");
                $sentenciaSQL->bindParam(":id", $txtID);
                $sentenciaSQL->execute();
                $libro = $sentenciaSQL->fetch(PDO::FETCH_ASSOC);
        
                if (isset($libro["portada"]) && ($libro["portada"] != "imagen.jpg")) {
                    if (file_exists("libros/" . $libro["portada"])) {
                        unlink("libros/" . $libro["portada"]);
                    }
                }
        
                if (isset($libro["pdf"]) && ($libro["pdf"] != "libro.pdf")) {
                    if (file_exists("pdf/" . $libro["pdf"])) {
                        unlink("pdf/" . $libro["pdf"]);
                    }
                }
        
                $sentenciaSQL = $conexion->prepare("DELETE FROM aprende_uml_libros WHERE id=:id");
                $sentenciaSQL->bindParam(":id", $txtID);
        
                if ($sentenciaSQL->execute()) {
                    header("Location: adminlibros.php");
                } else {
                    echo "Error al borrar el libro.";
                }
            } else {

                echo "ID de libro no válido.";
            }
            break;        
}

$sentenciaSQL = $conexion->prepare("SELECT * FROM aprende_uml_libros");
$sentenciaSQL->execute();
$listaLibros = $sentenciaSQL->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                Datos del Libro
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
                        <input type="text" required class="form-control" value="<?php echo htmlspecialchars((string)$txtTitulo); ?>" name="txtTitulo" id="txtTitulo" placeholder="Título del libro">
                    </div>
                    <div class="form-group">
                        <label for="txtDescripcion">Descripción:</label>
                        <textarea class="form-control" name="txtDescripcion" id="txtDescripcion" rows="4"><?php echo htmlspecialchars((string)$txtDescripcion); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="txtFecha">Fecha de Publicación:</label>
                        <input type="date" required class="form-control" value="<?php echo htmlspecialchars((string)$txtFecha); ?>" name="txtFecha" id="txtFecha">
                    </div>
                    <div class="form-group">
                        <label for="txtPortada">Portada:</label>
                        <?php if ($txtPortada != "") { ?>
                            <img class="img-thumbnail rounded" src="libros/<?php echo $txtPortada; ?>" width="100" alt="">
                        <?php } ?>
                        <input type="file" class="form-control" name="txtPortada" id="txtPortada" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label for="txtPDF">PDF:</label>
                        <?php if ($txtPDF != "") { ?>
                            <a href="pdf/<?php echo $txtPDF; ?>" target="_blank">Ver PDF</a>
                        <?php } ?>
                        <input type="file" class="form-control" name="txtPDF" id="txtPDF" accept=".pdf">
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
                    <div class="form-group">
                        <label for="txtAutor">Autor:</label>
                        <input type="text" required class="form-control" value="<?php echo htmlspecialchars((string)$txtAutor); ?>" name="txtAutor" id="txtAutor" placeholder="Autor del libro">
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
                Libros Publicados
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Portada</th>
                        <th>PDF</th>
                        <th>Categoría</th>
                        <th>Autor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listaLibros as $libro) { ?>
                        <tr>
                            <td><?php echo $libro["id"]; ?></td>
                            <td><?php echo $libro["titulo"]; ?></td>
                            <td><?php echo $libro["descripcion"]; ?></td>
                            <td><?php echo $libro["fecha"]; ?></td>
                            <td>
                                <img src="libros/<?php echo $libro["portada"]; ?>" width="80" alt="">
                            </td>
                            <td>
                                <?php if ($libro["pdf"] != "") { ?>
                                    <a href="pdf/<?php echo $libro["pdf"]; ?>" target="_blank">Ver PDF</a>
                                <?php } ?>
                            </td>
                            <td><?php echo $libro["categoria"]; ?></td>
                            <td><?php echo $libro["autor"]; ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="txtID" value="<?php echo $libro["id"]; ?>"/>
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
