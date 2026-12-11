# ***PRACTICA 10 DE TALLER DE BASE DE DATOS***

Esta practica consiste en realizar una conexion a una base de datos de una aplicacion a un servidor remoto y desde cualquier dispositivo.

# ***Tecnologias Aplicadas***
Las tecnologias aplicadas para esta aplicacion son:

**Base de Datos:** PostgreSQL (incluye PL/pgSQL, Triggers, Procedimientos Almacenados con SQL, aplicamos restricciones `CHECK` y Esquema de seguridad para los usuarios de la aplicacion.)

**Backend:** Se utilizo PHP 8.5 con `pdo_pgsql` (consultas preparadas y un control sobre el manejo de excepciones `PDOException`).

**Frontend:** Se utilizo el lenguaje de etiquetas HTML5, CSS (todo el diseño fue hecho con CSS).

**Servidor:** Apache HTTP Server en Ubuntu Linux (`~/public_html/practica10/`)

# ***Diseño de la Base de datos***
Mi diseño consta de **8 tablas** y **1 tabla de auditoria (`Bitacora`)**:

**Especializacion con Disjuncion (`d`):** La tabla  `Usuario` actua como una superclase y esta se divide en 3 tablas, una en `Estudiante` con prefijo `E`, `Instructor` con prefijo `I` y `Administrador` con prefijo `A`. Esta regla se garantiza mediante una restricción `CHECK` en el atributo `id_usuario`, esto impide que un mismo usuario pertenezca a dos roles simultáneamente.

**Llave Primaria Compuesta:** La tabla `Inscripcion` resuelve la relación de muchos a muchos entre `Estudiante` y `Curso` mediante la llave compuesta `(id_usuario_estudiante, id_curso)`.

**Tabla `Bitacora`:** Almacena automáticamente un historial con cada inserción, modificación o eliminación realizada en las demás tablas, guardando qué usuario hizo el cambio, cuándo ocurrió y los datos anteriores y nuevos para poder rastrear o revertir operaciones.

## ***Diagrama de la Base de datos (solo de las 8 tablas)***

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

