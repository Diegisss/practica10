function cambiar(){
    let contra, boton;
    contra = document.getElementById("contrasena");
    boton = document.getElementById("ver")

    if(contra.type === "password"){
        contra.type="text";
        /*texContent obtiene o reemplaza todo el texto de un nodo y ademas de todos sus hijos */
        boton.textContent="ocultar";
    }else{
        contra.type="password";
        boton.textContent="ver";
    }
}