//(funcion)(){
    var formulario = document.getElementById('formulario'),
		nombre = formulario.nombre,
		correo = formulario.correo,
        mensaje = formulario.mensaje,
        numero = formulario.numero,
        doctor = formulario.doctor,
		sexo = formulario.sexo,
		error = document.getElementById('error');
function validarNombre(e){
    if(nombre.value == '' || nombre == null){
        console.log('Completa el nombre');
        error.style.display = 'block';
        error.innerHTML = error.innerHTML + '<li>Ingresa Un Nombre</li>';
        e.preventDefault();
}else{
    error.style.display='none';
}
}

function validarCorreo(e){
     if(correo.value == '' || correo == null){
        console.log('Completa el correo');
        error.style.display = 'block';
        error.innerHTML = error.innerHTML + '<li>Ingresa Un Email</li>';
        e.preventDefault();
}else{
    error.style.display='none';

}
}
    function validarMensaje(e){
        if(nombre.value == '' || mensaje == null){
            console.log('Completa el mensaje');
            error.style.display = 'block';
            error.innerHTML = error.innerHTML + '<li>Ingresa Un Mensaje</li>';
            e.preventDefault();
    }else{
        error.style.display='none';

    }
}

        function validarNumero(e){
            if(nombre.value == '' || nombre == null){
                console.log('Completa el numero');
                error.style.display = 'block';
                error.innerHTML = error.innerHTML + '<li>Ingresa Un Numero</li>';
                e.preventDefault();
        }else{
            error.style.display='none';        

        

        
}
}




function validarDoctor(e){
    if(doctor.value == '' || doctor.value == null){
        console.log('Selecciona Un Especialista');
        error.style.display = 'block';
        error.innerHTML = error.innerHTML + '<li>Selecciona Un Especialista</li>';
        e.preventDefault();
    }else{
    error.style.display='none';

}
}


function validarSexo(e){
    if(sexo.value == '' || sexo.value == null){
        console.log('Selecciona Un Sexo');
        error.style.display = 'block';
        error.innerHTML = error.innerHTML + '<li>Selecciona Un Sexo</li>';
        e.preventDefault();
    }else{
    error.style.display='none';

}
}

function validarForm(e){
   error.innerHTML = '';
   error.style.display = 'block';
   validarNombre(e);
   validarCorreo(e);
   validarSexo(e);
   validarTerminos(e);
}


formulario.addEventListener('submit', validarForm);

//}())