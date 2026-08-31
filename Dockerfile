# Backend PHP de Lukas para Render (equivalente al nixpacks.toml de Railway).
# La imagen oficial php:8.4-cli ya incluye las extensiones curl, mbstring y openssl.
FROM php:8.4-cli

WORKDIR /app
COPY . /app

# Render inyecta el puerto en $PORT (por defecto 10000 en local).
# Se sirve la carpeta public/ con el servidor embebido de PHP, igual que en Railway.
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-10000} -t public"]
