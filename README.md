# Generador de Números Aleatorios

Aplicación PHP orientada a objetos que genera N números aleatorios y muestra estadísticas.

## Requisitos

- Docker + docker-compose
- Puerto 8082 mapeado

## Instalación

1. Colocar esta carpeta en `./html/noo/` del proyecto que contiene `docker-compose.yml`
2. Ejecutar `docker-compose up -d`
3. Abrir http://localhost:8082/noo/

## Uso

1. Ingresar la cantidad de números (n) entre 1 y 1000
2. (Opcional) Definir rango mínimo y máximo
3. Click en "Generar"

## Notas

- PHP 7.4 compatible
- Sin Composer (require_once)
- Sin bucles infinitos, switch o break
- PRG (Post/Redirect/Get) para evitar reenvío
