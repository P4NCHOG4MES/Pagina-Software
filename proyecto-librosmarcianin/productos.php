<?php include("cabecera.php"); ?>
<?php

$txtID=(isset($_POST['txtID']))?$_POST['txtID']:"";
$txtNombre=(isset($_POST['txtNombre']))?$_POST['txtNombre']:"";
$txtImagen=(isset($_FILES['txtImagen']['name']))?$_FILES['txtImagen']['name']:"";
$accion=(isset($_POST['accion']))?$_POST['accion']:"";

include("bd.php");

switch($accion){

    case "Agregar":

       
        $senteciaSQL= $conexion->prepare("INSERT INTO librosmarcianin_libros (nombre, imagen) VALUES (:nombre,:imagen);");
        $senteciaSQL->bindParam(':nombre',$txtNombre);
       
       $fecha= new DateTime();
       $nombreArchivo=($txtImagen!="")?$fecha->getTimestamp()."-".$_FILES["txtImagen"]["name"]:"imagen.jpg";

        $tmpImagen=$_FILES["txtImagen"]["tmp_name"];

        if($tmpImagen!=""){

            move_uploaded_file($tmpImagen,"img/".$nombreArchivo);
        }

        $senteciaSQL->bindParam(':imagen',$nombreArchivo);
        $senteciaSQL->execute();

        header("location:productos.php");
        break;

        case "Modificar":


            $senteciaSQL= $conexion->prepare("UPDATE librosmarcianin_libros SET nombre=:nombre WHERE id=:id");
            $senteciaSQL->bindParam(':nombre',$txtNombre);
            $senteciaSQL->bindParam(':id',$txtID);
            $senteciaSQL->execute();

            if($txtImagen!=""){

                $fecha= new DateTime();
                $nombreArchivo=($txtImagen!="")?$fecha->getTimestamp()."-".$_FILES["txtImagen"]["name"]:"imagen.jpg";
                $tmpImagen=$_FILES["txtImagen"]["tmp_name"];

                move_uploaded_file($tmpImagen,"img/".$nombreArchivo);

                $senteciaSQL= $conexion->prepare("SELECT imagen FROM librosmarcianin_libros WHERE id=:id");
                $senteciaSQL->bindParam(':id',$txtID);
                $senteciaSQL->execute();
                $libro=$senteciaSQL->fetch(PDO::FETCH_LAZY);
    
                if( isset($libro["imagen"]) &&($libro["imagen"]!="imagen.jpg") ){
                    
                    if(file_exists("img/".$libro["imagen"])){
    
                        unlink("img/".$libro["imagen"]);
                    }
    
                }

                $senteciaSQL= $conexion->prepare("UPDATE librosmarcianin_libros SET imagen=:imagen WHERE id=:id");
                $senteciaSQL->bindParam(':imagen',$nombreArchivo);
                $senteciaSQL->bindParam(':id',$txtID);
                $senteciaSQL->execute();
            }
            header("location:productos.php");
            break;

        case "Cancelar":
                header("location:productos.php");
                break;

        case "Seleccionar":

            $senteciaSQL= $conexion->prepare("SELECT * FROM librosmarcianin_libros WHERE id=:id");
            $senteciaSQL->bindParam(':id',$txtID);
            $senteciaSQL->execute();
            $libro=$senteciaSQL->fetch(PDO::FETCH_LAZY);

            $txtNombre=$libro['nombre'];
            $txtImagen=$libro['imagen'];

                    //echo "Presionado botón Seleccionar";
                    break;

        case "Borrar":

            $senteciaSQL= $conexion->prepare("SELECT imagen FROM librosmarcianin_libros WHERE id=:id");
            $senteciaSQL->bindParam(':id',$txtID);
            $senteciaSQL->execute();
            $libro=$senteciaSQL->fetch(PDO::FETCH_LAZY);

            if( isset($libro["imagen"]) &&($libro["imagen"]!="imagen.jpg") ){
                
                if(file_exists("../../img/".$libro["imagen"])){

                    unlink("../../img/".$libro["imagen"]);
                }

            }

            $senteciaSQL= $conexion->prepare("DELETE FROM librosmarcianin_libros WHERE id=:id");
            $senteciaSQL->bindParam(':id',$txtID);
            $senteciaSQL->execute();
            header("location:productos.php");
                    break;
}

$senteciaSQL= $conexion->prepare("SELECT * FROM librosmarcianin_libros");
$senteciaSQL->execute();
$listaLibros=$senteciaSQL->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="col-md-5">

<div class="card">
    <div class="card-header">
        Datos de libro
    </div>

    <div class="card-body">
        
    <form method="POST" enctype="multipart/form-data">

<div class = "form-group">
<label for="txtID">ID:</label>
<input type="text"  required readonly class="form-control" value="<?php echo $txtID; ?>" name="txtID" id="txtID" placeholder="ID">
</div>

<div class = "form-group">
<label for="txtNombre">Nombre:</label>
<input type="text" required class="form-control"  value="<?php echo $txtNombre; ?>" name="txtNombre" id="txtNombre" placeholder="Nombre">
</div>

<div class = "form-group">
<label for="txtNombre">Imagen</label>

<br/>

<?php  if($txtImagen!=""){  ?>

<img class="img-thumbnail rounded" src="img/<?php echo $txtImagen;?>" width="100px" alt="" srcset="">


<?php  }  ?>

<input type="file"  class="form-control"  name="txtImagen" id="txtImagen" placeholder="Nombre">
</div>

<div class="btn-group" role="group" aria-label="">
    <button type="submit" name="accion" <?php echo ($accion=="Seleccionar")?"disabled":""; ?> value="Agregar"  class="btn btn-success">Agregar</button>
    <button type="submit" name="accion" <?php echo ($accion==!"Seleccionar")?"disabled":""; ?> value="Modificar"  class="btn btn-warning">Modificar</button>
    <button type="submit" name="accion" <?php echo ($accion==!"Seleccionar")?"disabled":""; ?> value="Cancelar"  class="btn btn-info">Cancelar</button>
</div>


</form>




    </div>

    
</div>



</div>

<div class="col-md-7"> 
    

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Imagen</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($listaLibros as $libro) { ?>
        <tr>
            <td><?php echo $libro['id']?></td>
            <td><?php echo $libro['nombre']?></td>
            <td>
            
            <img class="img-thumbnail rounded" src="img/<?php echo $libro['imagen']?>" width="100px" alt="" srcset="">

           
            
            </td>
            
            <td>
                
        
        
            <form method="post">

            <input type="hidden" name="txtID" id="txtID" value="<?php echo $libro['id']; ?>">

            <input type="submit" name="accion" value="Seleccionar" class="btn btn-primary"/>

            <input type="submit" name="accion" value="Borrar" class="btn btn-danger"/>

            </form>
        
        </td>
        
        </tr>
        <?php } ?>
    </tbody>
</table>

</div>




<?php include("pie.php"); ?>