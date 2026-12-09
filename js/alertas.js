function contraIncorrecta(){
    let contras, usuario, contra;

    contras = {
        'administrador':'a24090897.BD.',
        'usuario1':'usuario1.BD.',
        'usuario2':'usuario2.BD.',
    };

    usuario = document.getElementById('usuario').value;
    contra = document.getElementById('contrasena').value;

    if(!usuario){
        alert("Aun no elige un usuario");
        return false;
    }
    if(!contra){
        alert("Aun no escribe la contraseña");
        return false;
    }
    if(contra!== contras[usuario]){
        alert("La contraseña es incorrecta");
        return false;
    }
    return true;
}