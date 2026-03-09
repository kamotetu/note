# 公式のAmazon Linux 2023ベースイメージを使用
FROM amazonlinux:2023

# 必要なパッケージをインストール
RUN dnf update -y && \
    dnf install -y httpd vim sudo autoconf gcc make tar procps gdb

# PHPおよびApacheをインストール
RUN dnf install -y php8.3 php-cli php-common php-pear php-devel php-mysqlnd php-pdo php-xml php-mbstring php8.3-intl php-soap

# GDライブラリおよびその他の依存関係をインストール
RUN dnf install -y libwebp libjpeg-turbo libpng libXpm freetype && \
    dnf install -y php8.3-gd

# libzipおよびzip拡張機能を有効にする
RUN dnf install -y libzip libzip-devel && \
    pecl install zip && \
    echo "extension=zip.so" > /etc/php.d/20-zip.ini

# Xdebugのインストール
RUN pecl install xdebug-3.3.2 && \
    echo "zend_extension=xdebug.so" > /etc/php.d/20-xdebug.ini

# libsodiumのインストール
WORKDIR /usr/src/libsodium
RUN curl -LO https://download.libsodium.org/libsodium/releases/LATEST.tar.gz && \
    tar -xzvf LATEST.tar.gz && \
    cd libsodium-stable && \
    ./configure && \
    make && \
    make check && \
    make install

# peclを使用してlibsodium拡張機能をインストール
RUN dnf install -y php-pear php-devel gcc make && \
    pecl install -f libsodium

#Composer install
RUN curl -sS https://getcomposer.org/installer \
  | php \
  && mv composer.phar /usr/bin/composer

RUN composer config -g repos.packagist composer https://packagist.jp

# Node.jsおよびnpmをインストール
RUN curl -sL https://rpm.nodesource.com/setup_20.x | bash - && \
    dnf install -y nodejs

# ドキュメントルートを設定
ENV APACHE_DOCUMENT_ROOT=/var/www/public

# Apacheを構成
RUN sed -i "s|DocumentRoot \"/var/www/html\"|DocumentRoot \"$APACHE_DOCUMENT_ROOT\"|g" /etc/httpd/conf/httpd.conf && \
    sed -i "s|<Directory \"/var/www/html\">|<Directory \"$APACHE_DOCUMENT_ROOT\">|g" /etc/httpd/conf/httpd.conf && \
    sed -i "s|AllowOverride None|AllowOverride All|g" /etc/httpd/conf/httpd.conf && \
    sed -i "s|DirectoryIndex index.html|DirectoryIndex index.php index.html|g" /etc/httpd/conf/httpd.conf

# php-fpmディレクトリを作成
RUN mkdir -p /run/php-fpm

COPY ./docker/php/php.ini /etc/php.d/dev.ini
COPY ./docker/php/entrypoint.sh /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]

# ポート80を公開
EXPOSE 80

# ApacheをFOREGROUNDで起動
CMD ["/bin/bash", "-c", "/usr/sbin/httpd && /usr/sbin/php-fpm -F"]