FROM nginx:alpine

# Copia la configuración de Nginx
COPY nginx/default.conf /etc/nginx/conf.d/default.conf

# Copia el código fuente HTML/CSS al directorio de Nginx
COPY src/ /var/www/html/