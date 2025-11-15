
## Arquitectura de capas para script de PHP ejecutando API REST
```bash
                    ┌──────────────────────────┐
                    │        CLIENTE           │
                    │   (Postman / Frontend)   │
                    └─────────────┬────────────┘
                                  │ HTTP Request
                                  ▼
                        ┌───────────────────┐
                        │   PRESENTACIÓN    │
                        │ (index + Router + │
                        │   Controllers)    │
                        └─────────┬─────────┘
                                  │ Llama al servicio
                                  ▼
                        ┌───────────────────┐
                        │     SERVICIO      │
                        │  (Business Logic  |
                        |  Validaciones  )  │
                        └─────────┬─────────┘
                                  │ Si OK → vuelve al servicio
                                  ▼
                        ┌───────────────────┐
                        │   REPOSITORIOS    │
                        │ (Acceso a datos   |
                        |   Conexion DB)    │
                        └─────────┬─────────┘
                                  │ Consultas SQL via PDO
                                  ▼
                        ┌───────────────────┐
                        │   BASE DE DATOS   │
                        └───────────────────┘
```

## Descripcion

implementacion de un CRUD utilizando PHP puro V8.1 para la ejecucion de API REST para ematener el control de contactos de un persona o una entidad

## SCRIPT SQL

```bash
    CREATE TABLE contacts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        age INT NOT NULL,
        email VARCHAR(120) UNIQUE NOT NULL,
        phones JSON NOT NULL
    );

```