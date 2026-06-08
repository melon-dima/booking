FROM php:8.5-fpm

RUN apt-get update && apt-get install -y \
    curl \
    ca-certificates \
    libcurl4-openssl-dev \
    libzip-dev \
    libpq-dev \
    unzip \
    nginx \
    cron \
    rsyslog \
    supervisor \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    nodejs \
    npm && \
    docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install pdo pdo_mysql pdo_pgsql pgsql zip gd bcmath curl

RUN usermod -u 1000 www-data
RUN groupmod -g 1000 www-data

RUN ln -sf /usr/sbin/php-fpm8.5 /usr/sbin/php-fpm 2>/dev/null || true

RUN sed -i 's/^listen = .*/listen = 127.0.0.1:9000/' /etc/php/8.5/fpm/pool.d/www.conf 2>/dev/null || true

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

COPY docker/nginx.conf /etc/nginx/conf.d/localhost.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/crontab /etc/cron.d/my_cron_job
COPY docker/10-cron.conf /etc/rsyslog.d/10-cron.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod 0644 /etc/cron.d/my_cron_job \
    && sed -i 's/\r$//' /etc/cron.d/my_cron_job \
    && sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && touch /var/log/syslog \
    && chmod 644 /var/log/syslog \
    && touch /var/log/cron.log /var/log/cron-test.log \
    && chmod 666 /var/log/cron.log /var/log/cron-test.log

RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html

WORKDIR /var/www/html

#CMD /usr/bin/supervisord
CMD ["/usr/local/bin/entrypoint.sh"]