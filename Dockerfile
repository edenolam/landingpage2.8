FROM php:5.6-apache

RUN docker-php-ext-install pdo_mysql opcache \
    && a2enmod rewrite \
    && sed -i 's|/var/www/html|/var/www/html/web|g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/web>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/landing.conf \
    && a2enconf landing

RUN printf 'date.timezone=Europe/Paris\n' > /usr/local/etc/php/conf.d/timezone.ini

RUN printf 'realpath_cache_size=4096K\nopcache.memory_consumption=128\nopcache.max_accelerated_files=20000\nopcache.enable_file_override=1\nopcache.validate_timestamps=1\nopcache.revalidate_freq=2\n' > /usr/local/etc/php/conf.d/performance.ini

WORKDIR /var/www/html
