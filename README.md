# ***PRACTICA 10 DE TALLER DE BASE DE DATOS***

Esta practica consiste en realizar una conexion a una base de datos de una aplicacion a un servidor remoto y desde cualquier dispositivo
```mermaid
erDiagram
    Usuario ||--o| Estudiante: "d"
    Usuario ||--o| Instructor: "d"
    Usuario ||--o| Administrador: "d"

    Estudiante ||--o{ Inscripcion : "Realiza"
    Instructor ||--o{ Curso : "Imparte"
    Curso ||--o{ Inscripcion : "Tiene"
    Categoria ||--o{ Curso: "Clasifica"
    Curso ||--o{ Leccion: "Contiene"

    Usuario{
        VARCHAR id_usuario PK
        VARCHAR nombre_pila
        VARCHAR apellido_pat
        VARCHAR apellido_mat
        VARCHAR correo_elec UK
        VARCHAR contrasena
    }

    Estudiante{
        VARCHAR id_usuario PK, FK
        INTEGER semestre
        VARCHAR carrera
    }

    Instructor{
        VARCHAR id_usuario PK, FK
        VARCHAR especialidad
        INTEGER sueldo
    }

    Administrador{
        VARCHAR id_usuario PK, FK
    }

    Curso{
        VARCHAR id_curso PK
        VARCHAR titulocur
        INTEGER duracion
        INTEGER costo
        VARCHAR id_cat FK
        VARCHAR id_usuario_instructor FK
    }

    Leccion{
        VARCHAR id_leccion PK
        VARCHAR titulolecci
        VARCHAR contenido
        INTEGER numorden
        VARCHAR id_curso FK
    }

    Categoria{
        VARCHAR id_cat PK
        VARCHAR nombrecat
        VARCHAR descripcion
    }

    Inscripcion{
        VARCHAR id_usuario_estudiante PK, FK
        VARCHAR id_curso PK, FK
        VARCHAR fecha
        INTEGER estado_actual
        INTEGER nota_calificacion
    }

```

 ```mermaid
erDiagram
Bitacora{
        SERIAL codbit PK
        VARCHAR operacion
        VARCHAR fecha
        VARCHAR hora
        VARCHAR objeto_info
        VARCHAR usuario
        VARCHAR valor_accesado
        VARCHAR valor_anterior
        VARCHAR valor_nuevo
    }
```

