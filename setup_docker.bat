@echo off
setlocal

echo ==========================================================
echo   Instalador de Docker - Gimnasio Monolito Modular
echo ==========================================================

:: 1. Copiar .env si no existe
if not exist .env (
    echo [1/5] Creando archivo .env desde .env.example...
    copy .env.example .env
) else (
    echo [1/5] El archivo .env ya existe, omitiendo copia.
)

:: 2. Levantar contenedores
echo [2/5] Levantando contenedores con Docker Compose...
docker-compose up -d --build

:: 3. Instalar dependencias de PHP
echo [3/5] Instalando dependencias de Composer (esto puede tardar)...
docker-compose exec app composer install --no-interaction --prefer-dist

:: 4. Generar App Key
echo [4/5] Generando Application Key de Laravel...
docker-compose exec app php artisan key:generate

:: 5. Ejecutar migraciones
echo [5/5] Ejecutando migraciones de base de datos...
docker-compose exec app php artisan migrate --force

echo ==========================================================
echo   INSTALACION COMPLETADA EXITOSAMENTE
echo ==========================================================
echo   App URL: http://localhost:8000 (o el puerto configurado)
echo   Dashboard: GET /api/dashboard/{user_id}
echo   Check-in: POST /api/check-in
echo ==========================================================

pause
