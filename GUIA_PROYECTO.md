# Guía del Proyecto: Monolito Modular (Acceso y Engagement)

Este proyecto es una implementación de una prueba técnica que gestiona la operativa de una cadena de gimnasios, separando las responsabilidades en módulos lógicos dentro de un mismo repositorio.

## 1. El Problema de Negocio
El sistema debe permitir que los usuarios entren al gimnasio de forma instantánea (**Check-in**). Tras entrar, se les debe asignar una **frase motivacional** obtenida de una API externa.
- El Check-in es crítico y no puede esperar a la API externa.
- La API externa puede fallar o ser lenta; el sistema debe ser resiliente.

## 2. Solución Técnica: Arquitectura de Monolito Modular

### Módulos Principales
- **AccessControl**: Es el corazón transaccional. Registra quién entra y por qué puerta.
- **Engagement**: Es el módulo de fidelización. Se encarga de las frases y el dashboard de usuario.
- **Shared**: Contiene la lógica que ambos módulos usan para comunicarse sin acoplarse.

### Cómo funciona el flujo (Ruta Crítica)
1. El usuario pasa su credencial (`POST /api/check-in`).
2. El sistema inicia una transacción de Base de Datos.
3. Guarda el registro de entrada en la tabla `check_ins`.
4. Crea un mensaje en la tabla `outbox_messages` que dice "Usuario X ha entrado".
5. Cierra la transacción y responde al usuario (Latencia mínima).
6. En segundo plano, un **Worker** detecta el mensaje en el Outbox y dispara un evento.
7. El módulo de **Engagement** recibe ese evento de forma asíncrona.
8. Engagement llama a la API de `DummyJSON`. Si falla, lo reintenta automáticamente hasta 5 veces.
9. Una vez obtenida la frase, actualiza el **Modelo de Lectura** (una tabla especial para el Dashboard).

## 3. Tecnologías Utilizadas
- **Laravel 13**: Framework principal.
- **Docker**: Para levantar PHP, MySQL y Redis de forma idéntica en cualquier máquina.
- **Redis**: Actúa como el motor de colas (mensajería) para que los procesos ocurran en segundo plano.
- **MySQL**: Base de datos relacional para la persistencia.

## 4. Principios de Diseño Aplicados
- **Arquitectura Hexagonal**: Cada módulo tiene sus capas de Dominio, Aplicación e Infraestructura.
- **Patrón Outbox**: Garantiza que si guardamos algo en la DB, el evento se envíe sí o sí.
- **CQRS**: Separamos las tablas donde escribimos (transaccionales) de las tablas donde leemos (dashboard), para que las consultas sean instantáneas.
- **ACL (Capa Anti-Corrupción)**: Protegemos nuestro código de cambios en la API externa de frases.

## 5. Instalación y Uso

### Requisitos
- Docker y Docker Compose instalados.

### Instalación Automática (Recomendado)

**En Windows:**
1. Haz doble clic en `setup_docker.bat`.
2. El script configurará el `.env`, levantará Docker e instalará todo automáticamente.

**En Linux / macOS:**
1. Abre una terminal.
2. Dale permisos de ejecución al script: `chmod +x setup_docker.sh`.
3. Ejecuta el script: `./setup_docker.sh`.

### Instalación Manual
1. Copiar `.env.example` a `.env`.
2. Levantar los contenedores:
   ```bash
   docker-compose up -d --build
   ```
3. Instalar dependencias:
   ```bash
   docker-compose exec app composer install
   ```
4. Generar la clave de la aplicación y migrar:
   ```bash
   docker-compose exec app php artisan key:generate
   docker-compose exec app php artisan migrate
   ```

### Endpoints Principales (Postman)
He incluido una colección de Postman lista para importar:
- Archivo: `postman_collection.json`
- **Check-in**: `POST /api/check-in` (JSON: `user_id`, `gate_id`)
- **Dashboard**: `GET /api/dashboard/{user_id}`

## 6. Pruebas y Calidad

El proyecto cuenta con una cobertura completa de pruebas:

- **Pruebas Unitarias**: Verifican la lógica pura de los Handlers, Event Bus y Adaptadores.
- **Pruebas de Característica (Feature)**: Verifican el flujo completo de los Endpoints (API).

Para ejecutar todas las pruebas:
```bash
php artisan test
```

### Pruebas de Resiliencia Específicas
Puedes probar el manejo de fallos de la API externa (DummyJSON) ejecutando:
```bash
php artisan test tests/Unit/Engagement/DummyJsonQuoteProviderTest.php
```
Esto demuestra cómo el sistema responde ante errores 500 o timeouts de terceros sin afectar la estabilidad del resto de módulos.
