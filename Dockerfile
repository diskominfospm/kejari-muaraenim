FROM dunglas/frankenphp

ENV SERVER_NAME=kejari-muaraenim.kejaksaan.go.id

RUN apt-get update && apt-get install -y \
    && install-php-extensions \
    bcmath \
    pdo_mysql \
    xml \
    mbstring \
    zip \
    curl \
    pcntl \
    intl \
    && rm -rf /var/lib/apt/lists/*

COPY . /app

ENTRYPOINT ["php", "artisan", "octane:frankenphp"]
