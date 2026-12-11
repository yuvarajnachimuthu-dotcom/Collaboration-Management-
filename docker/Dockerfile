FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    unzip libaio1t64 wget \
    && ln -s /usr/lib/x86_64-linux-gnu/libaio.so.1t64 /usr/lib/x86_64-linux-gnu/libaio.so.1 || true \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /opt/oracle
RUN wget -q https://download.oracle.com/otn_software/linux/instantclient/2340000/instantclient-basic-linux.x64-23.4.0.24.05.zip \
    && wget -q https://download.oracle.com/otn_software/linux/instantclient/2340000/instantclient-sdk-linux.x64-23.4.0.24.05.zip \
    && unzip -oq instantclient-basic-linux.x64-23.4.0.24.05.zip \
    && unzip -oq instantclient-sdk-linux.x64-23.4.0.24.05.zip \
    && rm -f *.zip \
    && echo "/opt/oracle/instantclient_23_4" > /etc/ld.so.conf.d/oracle-instantclient.conf \
    && ldconfig

RUN echo "instantclient,/opt/oracle/instantclient_23_4" | pecl install oci8 \
    && docker-php-ext-enable oci8

WORKDIR /var/www/html
