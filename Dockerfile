FROM php:8.1-apache

# Instala as extensões necessárias
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copia o conteúdo do projeto para o container
COPY . /var/www/html/

EXPOSE 80
