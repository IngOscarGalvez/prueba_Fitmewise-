#!/bin/bash

# Colores para la salida
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}==========================================================${NC}"
echo -e "${BLUE}   Instalador de Docker - Gimnasio Monolito Modular (Linux)${NC}"
echo -e "${BLUE}==========================================================${NC}"

# 1. Copiar .env si no existe
if [ ! -f .env ]; then
    echo -e "${GREEN}[1/5]${NC} Creando archivo .env desde .env.example..."
    cp .env.example .env
else
    echo -e "${GREEN}[1/5]${NC} El archivo .env ya existe, omitiendo copia."
fi

# 2. Levantar contenedores
echo -e "${GREEN}[2/5]${NC} Levantando contenedores con Docker Compose..."
docker-compose up -d --build

# 3. Instalar dependencias de PHP
echo -e "${GREEN}[3/5]${NC} Instalando dependencias de Composer..."
docker-compose exec app composer install --no-interaction --prefer-dist

# 4. Generar App Key
echo -e "${GREEN}[4/5]${NC} Generando Application Key de Laravel..."
docker-compose exec app php artisan key:generate

# 5. Ejecutar migraciones
echo -e "${GREEN}[5/5]${NC} Ejecutando migraciones de base de datos..."
docker-compose exec app php artisan migrate --force

echo -e "${BLUE}==========================================================${NC}"
echo -e "${GREEN}   INSTALACION COMPLETADA EXITOSAMENTE${NC}"
echo -e "${BLUE}==========================================================${NC}"
echo -e "   App URL: http://localhost:8000"
echo -e "   Dashboard: GET /api/dashboard/{user_id}"
echo -e "   Check-in: POST /api/check-in"
echo -e "${BLUE}==========================================================${NC}"
