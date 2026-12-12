function validar() {
    var nombre, apellidos, Reservacion, usuario, clave, telefono, expresion;
    nombre = document.getElementById("nombre").value;
    apellidos = document.getElementById("apellidos").value;
    Reservacion = document.getElementById("Reservacion").value;
    usuario = document.getElementById("usuario").value;
    clave = document.getElementById("clave").value;
    telefono = document.getElementById("telefono").value;

    if(nombre === "" || apellidos === "" || Reservacion === "" || usuario === "" || clave === "" || telefono === ""){
    alert("Todos los campos son obligatorios");
    return false;
    }
    else if (nombre.length>50){
        alert("El nombre es muy largo");
        return false;
    }
    else if (apellidos.length>50){
        alert("Los apellidos son muy largos");
        return false;
    }
    else if (Reservacion.length>100){
        alert("Usar una fecha corta");
        return false;
    }

    else if (usuario.length>50){
        alert("El usuario es muy largo");
        return false;
    }
    else if (clave.length>40){
        alert("La clave es muy larga");
        return false;
    }
    else if (telefono.length>20){
        alert("El telefono es muy largo");
        return false;
    }
    else if (isNaN(telefono)){
        alert("El telefono ingresado no es un numero");
        return false;
    }
}