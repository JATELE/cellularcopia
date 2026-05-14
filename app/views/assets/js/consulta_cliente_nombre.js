const variable_dni = document.getElementById("dni_cliente");
variable_dni.addEventListener("keyup", function (){
    
    this.value = this.value.replace(/[^0-9]/g, '');
    if(this.value.length === 9){
        alert("El DNI solo debe contar con 8 digitos")
    }else{
        console.log("El número es: " + this.value);
       
        $.ajax({
            url: "../controllers/ClienteConsultaController.php",
            type: "GET",
            data: {
                dni_c: this.value
            },
            success:function(respuesta){
                console.log(respuesta);
                const variable_tabla = document.getElementById("contenedor_datos");
                variable_tabla.innerHTML = `
                                            <tr>
                                                <td>#</td>
                                                <td>${respuesta[0].dni}</td>
                                                <td>${respuesta[0].nombre}</td>
                                                <td>${respuesta[0].apellido}</td>
                                                <td>${respuesta[0].correo}</td>
                                                <td>${respuesta[0].estado}</td>
                                            </tr>
                                            `
            }
        })
        
    }

    
});

