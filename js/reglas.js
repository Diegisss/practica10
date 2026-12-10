document.addEventListener('DOMContentLoaded', () => {

    function activarReglas(idInput, idCaja, reglas, callbackExtra) {
        let input = document.getElementById(idInput);
        let caja = document.getElementById(idCaja);
        if (!input || !caja) return;

        input.addEventListener('focus', () => {caja.style.display = 'block'; input.dispatchEvent(new Event('input'));});
        input.addEventListener('blur', () => caja.style.display = 'none');

        input.addEventListener('input', () => {
            let valor = input.value;
            reglas.forEach(regla => {
                let p = document.getElementById(regla.id);
                if (!p) return;

                if (regla.validar(valor)) {
                    p.classList.add('cumplido');
                    p.innerHTML = '<img src="images/reglas/bien.png" class="icono-regla" alt="bien"> ' + regla.texto;
                } else {
                    p.classList.remove('cumplido');
                    p.innerHTML = '<img src="images/reglas/mal.png" class="icono-regla" alt="bien"> ' + regla.texto;
                }
            });

            if (callbackExtra) callbackExtra(valor);
        });
    }

    function obtenerOrdenesOcupados(){
        let selectCurso = document.getElementById('select_id_curso');
        if(!selectCurso || !selectCurso.value) return [];
        let opcion = selectCurso.options[selectCurso.selectedIndex];
        let raw = opcion.dataset.ordenes || '';
        return raw ? raw.split(',').map(n => n.trim()) : [];
    }
    /*aqui comienzan las restricciones de mi tabla usuario */

    activarReglas('id_usuario', 'reglas-id_usuario', [
        {
            id: 'r-rol',
            texto: 'Inicia con E (Estudiante), I (Instructor) o A (Admin)',
            validar: v => /^[EIA]/.test(v)
        },
        {
            id: 'r-anio',
            texto: '2 dígitos del año de ingreso (ej. 24, 23, 22, 25, 26)',
            validar: v => /^[EIA][0-9]{2}/.test(v)
        },
        {
            id: 'r-plantel',
            texto: 'Número de plantel fijo: 09',
            validar: v => /^[EIA][0-9]{2}09/.test(v)
        },
        {
            id: 'r-registro',
            texto: '4 dígitos de registro entre 0001 y 1700',
            validar: v => {
                if (!/^[EIA][0-9]{2}09[0-9]{4}$/.test(v)) return false;
                let num = parseInt(v.slice(5, 9), 10);
                return num >= 1 && num <= 1700;
            }
        }
    ], (valor) => {
        let preview = document.getElementById('preview-id_usuario');
        if (!preview) return;

        let roles = { E: 'Estudiante', I: 'Instructor', A: 'Administrador' };

        let rol = roles[valor[0]] || '?';
        let anio = valor.length >= 3 ? '20' + valor.slice(1, 3) : '??';
        let plantel = valor.length >= 5 ? valor.slice(3, 5) : '??';
        let registro = valor.length === 9 ? valor.slice(5, 9) : '????';

        preview.textContent = `Desglose: ${rol} | Año: ${anio} | Plantel: ${plantel} | Registro: ${registro}`;
    });

    activarReglas('nombre_pila', 'reglas-nombre_pila', [
        {
            id: 'r-nom-char',
            texto: 'Solo letras (sin acentos ni ñ), espacios y puntos',
            validar: v => /^[A-Za-z .]+$/.test(v)
        },
        {
            id: 'r-nom-len',
            texto: 'Entre 1 y 20 caracteres',
            validar: v => v.length >= 1 && v.length <= 20
        }
    ]);

    activarReglas('apellido_pat', 'reglas-apellido_pat', [
        {
            id: 'r-pat-char',
            texto: 'Solo letras (sin acentos ni ñ), espacios y puntos',
            validar: v => /^[A-Za-z .]+$/.test(v)
        },
        {
            id: 'r-pat-len',
            texto: 'Entre 1 y 15 caracteres',
            validar: v => v.length >= 1 && v.length <= 15
        }
    ]);

    activarReglas('apellido_mat', 'reglas-apellido_mat', [
        {
            id: 'r-mat-char',
            texto: 'Solo letras (sin acentos ni ñ), espacios y puntos',
            validar: v => /^[A-Za-z .]+$/.test(v)
        },
        {
            id: 'r-mat-len',
            texto: 'Entre 1 y 15 caracteres',
            validar: v => v.length >= 1 && v.length <= 15
        }
    ]);

    activarReglas('correo_elec', 'reglas-correo_elec', [
        {
            id: 'r-cor-ini',
            texto: 'Inicia con una letra mayuscula',
            validar: v => /^[A-Z]/.test(v)
        },
        {
            id: 'r-cor-fmt',
            texto: 'Formato válido con @ y dominio (ej. @gmail.com)',
            validar: v => /^[A-Z][a-z0-9]*@[a-z0-9.-]+\.[a-z]+$/.test(v)
        },
        {
            id: 'r-cor-len',
            texto: 'Máximo 25 caracteres',
            validar: v => v.length > 0 && v.length <= 25
        }
    ]);

    activarReglas('contrasena', 'reglas-contrasena', [
        {
            id: 'r-pas-len',
            texto: 'Exactamente 6 caracteres',
            validar: v => v.length === 6
        },
        {
            id: 'r-pas-ini',
            texto: 'Inicia con una letra mayuscula',
            validar: v => /^[A-Z]/.test(v)
        },
        {
            id: 'r-pas-min',
            texto: 'Contiene al menos una letra minuscula más',
            validar: v => /[a-z]/.test(v)
        },
        {
            id: 'r-pas-num',
            texto: 'Contiene al menos un número (0-9)',
            validar: v => /[0-9]/.test(v)
        },
        {
            id: 'r-pas-alfa',
            texto: 'Solo minúsculas y números después de la primera letra',
            validar: v => /^[A-Z][a-z0-9]*$/.test(v)
        }
    ]);

    /*Aqui empiezan las restricciones de mi tabla estudiante */
    activarReglas('semestre', 'reglas-semestre', [
        {
            id: 'r-sem-rango',
            texto: 'Ingrese el semestre que está cursando (número entero del 0 al 12)',
            validar: v => {
                let val = v.trim();
                let num = Number(val);
                return val !== '' && Number.isInteger(num) && num >= 0 && num <= 12;
            }
        }
    ]);

    /*comienzan las restricciones de mi tabla instructor */
    activarReglas('especialidad', 'reglas-especialidad', [
        {
            id: 'r-esp-ini',
            texto: 'Inicia con una letra mayúscula',
            validar: v => /^[A-Z]/.test(v)
        },
        {
            id: 'r-esp-char',
            texto: 'Solo letras minúsculas y espacios después (sin acentos ni ñ)',
            validar: v => /^[A-Z][a-z ]*$/.test(v)
        },
        {
            id: 'r-esp-len',
            texto: 'Entre 1 y 40 caracteres',
            validar: v => v.length >= 1 && v.length <= 40
        }
    ]);

    activarReglas('sueldo', 'reglas-sueldo', [
        {
            id: 'r-sue-rango',
            texto: 'Opcional (por defecto 12000) o número entero entre 9000 y 35000',
            validar: v => {
                let val = v.trim();
                if (val === '') return true;
                let num = Number(val);
                return Number.isInteger(num) && num >= 9000 && num <= 35000;
            }
        }
    ]);

    /* comienzan las restricciones de mi tabla categoria */

    activarReglas('id_cat', 'reglas-id_cat', [
        {
            id: 'r-cat-ini',
            texto: 'Inicia con CAT en mayúsculas',
            validar: v => /^CAT/.test(v)
        },
        {
            id: 'r-cat-num',
            texto: 'Seguido de exactamente 2 dígitos (ej. CAT01)',
            validar: v => /^CAT[0-9]{2}$/.test(v)
        }
    ]);

    activarReglas('nombrecat', 'reglas-nombrecat', [
        {
            id: 'r-ncat-char',
            texto: 'Solo letras (sin acentos ni ñ) y espacios',
            validar: v => /^[A-Za-z ]+$/.test(v)
        },
        {
            id: 'r-ncat-len',
            texto: 'Entre 1 y 50 caracteres',
            validar: v => v.length >= 1 && v.length <= 50
        }
    ]);

    activarReglas('descripcion', 'reglas-descripcion', [
        {
            id: 'r-desc-char',
            texto: 'Solo letras (sin acentos ni ñ), números y espacios',
            validar: v => /^[A-Za-z0-9 ]+$/.test(v)
        },
        {
            id: 'r-desc-len',
            texto: 'Entre 1 y 100 caracteres',
            validar: v => v.length >= 1 && v.length <= 100
        }
    ]);

    /*comienzo las restricciones de mi tabla leccion*/
    activarReglas('id_leccion', 'reglas-id_leccion', [
        {
            id: 'r-lec-ini',
            texto: 'Inicia con LEC en mayúsculas',
            validar: v => /^LEC/.test(v)
        },
        {
            id: 'r-lec-num',
            texto: 'Seguido de un número del 1 al 99 sin cero a la izquierda (ej. LEC1, LEC23)',
            validar: v => /^LEC[1-9][0-9]?$/.test(v)
        }
    ]);

    activarReglas('titulolecci', 'reglas-titulolecci', [
        {
            id: 'r-tlec-char',
            texto: 'Solo letras (sin acentos ni ñ), números y espacios',
            validar: v => /^[A-Za-z0-9 ]+$/.test(v)
        },
        {
            id: 'r-tlec-len',
            texto: 'Entre 1 y 60 caracteres',
            validar: v => v.length >= 1 && v.length <= 60
        }
    ]);

    activarReglas('contenido', 'reglas-contenido', [
        {
            id: 'r-cont-char',
            texto: 'Solo letras (sin acentos ni ñ), números y espacios',
            validar: v => /^[A-Za-z0-9 ]+$/.test(v)
        },
        {
            id: 'r-cont-len',
            texto: 'Entre 1 y 80 caracteres',
            validar: v => v.length >= 1 && v.length <= 80
        }
    ]);

    activarReglas('numorden', 'reglas-numorden', [
        {
            id: 'r-ord-rango',
            texto: 'Número entero entre 1 y 99 (sin repetir en el mismo curso)',
            validar: v => {
                let val = v.trim();
                let num = Number(val);
                return val !== '' && Number.isInteger(num) && num >= 1 && num <= 99;
            }
        },
        {
            id: 'r-ord-unico',
            texto: 'No esta repetido en el curso seleccionado',
            validar: v =>{
                let val = v.trim();
                if(val === '') return false;
                return !obtenerOrdenesOcupados().includes(val);
            }
        }
    ], (valor)=>{
        let inputOrden = document.getElementById('numorden');
        if(!inputOrden) return;

        let val = valor.trim();
        if(val !== '' && obtenerOrdenesOcupados().includes(val)){
            inputOrden.setCustomValidity('Este numero de orden ya esta ocupado en el curso seleccionado');
        }else{
            inputOrden.setCustomValidity('');
        }
    });

    let selectCurso = document.getElementById('select_id_curso');
    let inputNumOrden = document.getElementById('numorden');

    if(selectCurso && inputNumOrden){
        selectCurso.addEventListener('change', () => {
            inputNumOrden.dispatchEvent(new Event('input'));
        });
    }

    /* comienzan las restricciones de mi tabla curso */
    activarReglas('id_curso', 'reglas-id_curso', [
        {
            id: 'r-cur-ini',
            texto: 'Inicia con C en mayúscula',
            validar: v => /^C/.test(v)
        },
        {
            id: 'r-cur-num',
            texto: 'Seguido de 1 o 2 dígitos (ej. C1, C01, C99)',
            validar: v => /^C[0-9]{1,2}$/.test(v)
        }
    ]);

    activarReglas('titulocur', 'reglas-titulocur', [
        {
            id: 'r-tcur-char',
            texto: 'Solo letras (sin acentos ni ñ) y espacios',
            validar: v => /^[A-Za-z ]+$/.test(v)
        },
        {
            id: 'r-tcur-len',
            texto: 'Entre 1 y 60 caracteres',
            validar: v => v.length >= 1 && v.length <= 60
        }
    ]);

    activarReglas('costo', 'reglas-costo', [
        {
            id: 'r-cos-rango',
            texto: 'Número entero entre 1500 y 4200',
            validar: v => {
                let val = v.trim();
                let num = Number(val);
                return val !== '' && Number.isInteger(num) && num >= 1500 && num <= 4200;
            }
        }
    ]);

    /*comienza las restricciones de mi tabla inscripcion */
    activarReglas('estado_actual', 'reglas-estado_actual', [
        {
            id: 'r-est-rango',
            texto: 'Numero entero entre 0 y 100 (avance del estudiante)',
            validar: v => {
                let val = v.trim();
                let num = Number(val);
                return val !== '' && Number.isInteger(num) && num >= 0 && num <= 100;
            }
        }
    ]);

    activarReglas('nota_calificacion', 'reglas-nota_calificacion', [
        {
            id: 'r-not-rango',
            texto: 'Número entero entre 0 y 100 (70-100 aprobatoria, 0-69 reprobatoria)',
            validar: v => {
                let val = v.trim();
                let num = Number(val);
                return val !== '' && Number.isInteger(num) && num >= 0 && num <= 100;
            }
        }
    ]);
});