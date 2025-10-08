FROM dunglas/frankenphp:1.9-php8.4-bookworm

RUN install-php-extensions \
	pdo_mysql \
	gd \
	intl \
	zip \
    redis \
    @composer \
    pcntl

RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

EXPOSE 80
