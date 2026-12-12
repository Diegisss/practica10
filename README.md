# ***PRACTICA 10 DE TALLER DE BASE DE DATOS***

Esta practica consiste en realizar una conexion a una base de datos de una aplicacion a un servidor remoto y desde cualquier dispositivo.

# ***Tecnologias Aplicadas***
Las tecnologias aplicadas para esta aplicacion son:

**Base de Datos:** PostgreSQL (incluye PL/pgSQL, Triggers, Procedimientos Almacenados con SQL, aplique restricciones `CHECK` y Esquema de seguridad para los usuarios de la aplicacion.)

**Backend:** Se utilizo PHP 8.5 con `pdo_pgsql` (consultas preparadas y un control sobre el manejo de excepciones `PDOException`).

**Frontend:** Se utilizo el lenguaje de etiquetas HTML5, CSS (todo el diseño fue hecho con CSS [`login.css`, `panel.css`, `restricciones.css`]) y JavaScript para la parte de las alertas, eventos y varias cosas más (`alertas.js`, `evento.js`, `num_orden.js`, `reglas.js`) junto con algunas imagenes (`images/reglas/`) para validar reglas y manejar eventos en los formularios como los botones de ver y ocultar.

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
## ***Tabla de Auditoria o Bitacora***

```mermaid

erDiagram
    8_Tablas_BD ||..o{ Triggers_y_Funciones : "AFTER INSERT / UPDATE / DELETE"
    Triggers_y_Funciones ||..o{ Bitacora : "registra TG_OP, OLD y NEW"
    Bitacora ||..o| Procedimiento_Recuperar : "CALL recuperar(codbit)"
    Procedimiento_Recuperar ||..o{ 8_Tablas_BD : "EXECUTE format (INSERT / UPDATE / DELETE)"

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

# ***Triggers, Seguridad y Recuperación de los Datos***

Para no depender nada mas de PHP al momento de cuidar los datos, toda la parte de auditoria y recuperacion quedo programada directo en **PostgreSQL**

**Triggers y Funciones en PL/pgSQL:** Cada una de las 8 tablas tiene **3 triggers independientes** (**24 en total**): uno es `AFTER INSERT`, otro es `AFTER UPDATE` y otro es `AFTER DELETE` (`FOR EACH ROW`), ligados a sus funciones de auditoría. Cada vez que se inserta, actualiza o borra un registro, la función correspondiente guarda automáticamente en `Bitacora` qué operación se hizo (`TG_OP`), en qué tabla (`TG_TABLE_NAME`), qué usuario la ejecutó, la fecha, la hora, la llave primaria en `valor_accesado` y cómo estaba la fila antes y después (`OLD` y `NEW`).

**Procedimiento Almacenado `recuperar()`:** Si se llega a borrar o modificar algo por error, se puede revertir desde PostgreSQL ejecutando `CALL recuperar(codbit)`. Este procedimiento busca el movimiento en `Bitacora` y arma dinámicamente con `EXECUTE format` la consulta contraria (`DELETE`, `UPDATE` o `INSERT`) para regresar el registro como estaba.

**Esquema de Seguridad:** En la base de datos también configuré un esquema de seguridad con roles para que los usuarios de la aplicación solo tengan permisos sobre las tablas, funciones y secuencias que realmente ocupan.

## ***Flujo de los Triggers y Recuperación***

```mermaid
flowchart TD
    A["Las 8 tablas de la BD"] -->|"AFTER INSERT / AFTER UPDATE / AFTER DELETE"| B["Triggers (3 por tabla---24 en total)"]
    B -->|"Ejecutan"| C["Funciones de Auditoría (PL/pgSQL)"]
    C -->|"Guardan TG_OP, OLD y NEW"| D[("Bitacora")]
    D -->|"CALL recuperar(codbit)"| E["Procedimiento recuperar()"]
    E -->|"EXECUTE format"| A
```

# ***Funcionamiento de la Aplicación Web***

**Inicio de sesión y cierre de sesión:** Es donde se validan las credenciales del usuario (`login.html` y `procesarLogin.php`) para poder acceder al panel principal (`index.php`) desde la computadora o el celular, y cerrar la sesión de forma segura con `cerrar.php`.

**Consultas:** Muestra en pantalla los registros guardados de la tabla que se seleccione mediante `form_consultar.php` y `consultar.php`.

**Inserción y Actualización:** Reciben los datos de los formularios (`form_insertar.php` y `form_actualizar.php`), validan reglas y orden en tiempo real con `reglas.js` y `num_orden.js`, y los mandan al motor de base de datos usando consultas preparadas con PDO para evitar inyección SQL y respetar las restricciones `CHECK` y llaves foráneas. En cuanto al apartado de actualizar (`actualizar.php`) se evalúa qué tabla se está editando para modificar únicamente sus campos correspondientes.

**Eliminación:** Permite elegir qué registro borrar (`form_borrar.php` y `nota_borrar.html`). Como `Inscripcion` tiene una llave primaria compuesta, en el formulario se juntan ambos IDs con `implode('|')` y en `borrar.php` se vuelven a separar con `explode('|')`. Además, metí la ejecución dentro de un `try / catch` con `PDOException` para que, si se intenta borrar un registro que está ligado/asociado a otra tabla por llave foránea, no truene la página y avise por qué no se pudo eliminar.

**Carpeta de Inspección (`inspeccionar`):** En esta carpeta va a permitir revisar directamente desde la web los registros guardados en `Bitacora` (`form_bitacora.php` / `bitacora.php`), consultar los permisos del usuario activo en PostgreSQL (`form_permisos.php` / `permisos.php`) y revertir cambios ejecutando `CALL recuperar(codbit)` (`form_recuperar.php` / `recuperar.php`).

# ***Estructura del Proyecto***

```text
PRACTICA10/
├── css/
│   ├── login.css                     # Diseño del inicio de sesion
│   ├── panel.css                     # Diseño del panel (index.php)
│   └── restricciones.css             # Diseño para mostrar las restricciones en los campos
├── formularios/
│   ├── autorizacion/
│   │   ├── login.html                # Apartado de inicio de sesión
│   │   └── Usuarios.php              # Gestión de usuarios de acceso
│   ├── inspeccionar/
│   │   ├── form_bitacora.php         # Consulta visual de movimientos en bitácora
│   │   ├── form_permisos.php         # Consulta de privilegios del usuario
│   │   └── form_recuperar.php        # Formulario para revertir cambios por codbit
│   └── operaciones/
│       ├── form_actualizar.php       # Formularios para editar registros
│       ├── form_borrar.php           # Selección de registros para eliminar
│       ├── form_consultar.php        # Selección de tabla a consultar
│       ├── form_insertar.php         # Formularios para dar de alta registros
│       └── nota_borrar.html          # Aviso sobre restricciones al eliminar
├── images/
│   └── reglas/
│       ├── bien.png                  # Imagen de regla cumplida
│       └── mal.png                   # Imagen de regla incumplida
├── js/
│   ├── alertas.js                    # Alertas y mensajes en interfaz
│   ├── evento.js                     # Control de eventos del DOM
│   ├── num_orden.js                  # Numeración de orden para lecciones
│   └── reglas.js                     # Validación en tiempo real de restricciones
├── php/
│   ├── autorizacion/
│   │   └── procesarLogin.php         # Validación de credenciales
│   ├── conexion/
│   │   ├── cerrar.php                # Cierre/Eliminacion de sesión
│   │   └── conexion.php              # Conexión PDO a PostgreSQL
│   ├── inspeccionar/
│   │   ├── bitacora.php              # Consultar registros de Bitacora
│   │   ├── permisos.php              # Consulta de permisos en PostgreSQL
│   │   └── recuperar.php             # Ejecución de CALL recuperar(codbit)
│   └── operaciones/
│       ├── actualizar.php            # Actualización
│       ├── borrar.php                # Eliminación
│       ├── consultar.php             # Consulta para ver datos en tablas
│       └── insertar.php              # Inserción con consultas preparadas
├── index.php                         # Panel principal de navegación
└── README.md                         # Documentación del proyecto
```

# ***Creador Del Proyecto***

**Nombre Completo:** Diego Jaimes Escobar

**Número De Control:** 24090897

**Carrera:** Ingeniería En Sistemas Computacionales

**Materia:** Taller De Base De Datos