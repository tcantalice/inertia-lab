FROM docker.io/dunglas/frankenphp:php8.4-bookworm

SHELL ["/bin/bash", "-o", "pipefail", "-c"]

ARG UID=1000
ARG GID=1000

ENV COMPOSER_ALLOW_SUPERUSER 1
ENV COMPOSER_PROCESS_TIMEOUT 900
ENV COMPOSER_DISABLE_XDEBUG_WARN 1
ENV HOME /home/developer

# Instalação do composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Instalação do Node.js 22 e pacotes do sistema
RUN apt-get update && \
    apt-get install -y ca-certificates curl gnupg && \
    mkdir -p /etc/apt/keyrings && \
    curl -fsSL https://deb.nodesource.com/gpgkey/nodesource-repo.gpg.key | gpg --dearmor -o /etc/apt/keyrings/nodesource.gpg && \
    echo "deb [signed-by=/etc/apt/keyrings/nodesource.gpg] https://deb.nodesource.com/node_22.x nodistro main" | tee /etc/apt/sources.list.d/nodesource.list && \
    apt-get update && \
    apt-get install -y \
    git \
    libc6-dev \
    libpng16-16 \
    libpng-dev \
    libxml2 \
    libxml2-dev \
    libzip-dev \
    openssh-client \
    libpq-dev \
    postgresql-client \
    fonts-dejavu \
    unzip \
    nodejs && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# Instalação do Yarn
RUN corepack enable

# Extensões do PHP
RUN docker-php-ext-install -j"$(nproc)" \
    bcmath \
    ftp \
    gd \
    pcntl \
    pdo \
    pdo_pgsql \
    pgsql \
    zip

# Cria usuário e grupo, e ajusta permissões
RUN groupadd --gid ${GID} developer && \
    useradd --uid ${UID} --gid ${GID} --create-home --shell /bin/bash developer && \
    chown -R developer:developer ${HOME} /app /data /config

USER developer

CMD [ "sleep", "infinite" ]
