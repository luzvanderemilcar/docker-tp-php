<<<<<<< HEAD
# syntax=docker/dockerfile:1
FROM php:8.2-apache
LABEL org.opencontainers.image.title="tp-docker-php" \
 org.opencontainers.image.description="Application pédagogique PHP Apache"
WORKDIR /var/www/html
COPY index.php health.php ./
RUN chown -R www-data:www-data /var/www/html
EXPOSE 80
HEALTHCHECK --interval=20s --timeout=3s --start-period=10s --retries=3 \
=======
# syntax=docker/dockerfile:1
FROM php:8.2-apache
LABEL org.opencontainers.image.title="tp-docker-php" \
 org.opencontainers.image.description="Application pédagogique PHP Apache"
WORKDIR /var/www/html
COPY index.php health.php ./
RUN chown -R www-data:www-data /var/www/html
EXPOSE 80
HEALTHCHECK --interval=20s --timeout=3s --start-period=10s --retries=3 \
>>>>>>> fe605cec19625858004d81ba778548be8429b002
 CMD curl -fsS http://localhost/health.php || exit 1