# Pull official docker image of PHP-FPM from dockerhub
FROM php:8.2-fpm
# Create User to be used in docker (this will not be root)
ARG user
ARG uid
# Set working directory
# --- SKIPPED WORKDIR /var/www
# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    build-essential \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libjpeg-dev \
    libfreetype6-dev \
    locales \
    jpegoptim optipng pngquant gifsicle \
    vim \
    libzip-dev \
    libpq-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd

# Clear cache - creates package manager & removes all packages installed that are not needed
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring zip exif pcntl bcmath gd

# Install Composer into your application (":latest" may be removed)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# add user
RUN useradd -u $uid -ms /bin/bash -g www-data $user
# Copy the existing application directory contents to the working directory / must match working_dir in docker-compose.yml
COPY . /var/www
# Change ownership (chown) of all files in current directory
COPY --chown=$user:www-data . /var/www
# Set user to current user so any command runs by user is passed
USER $user
# Expose port 9000 and start php-fpm server (9000 is used in aegis(?) application)
EXPOSE 9000
CMD ["php-fpm"]


# removed USER www-data
# REMOVED ... RUN groupadd --force -g 1000 sail
# RUN useradd -u $uid -ms
 # Install Redis PHP extension
# RUN pecl install redis && docker-php-ext-enable redis
