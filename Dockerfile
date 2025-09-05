# Dockerfile
# Rocky Linux 10, PHP 8.4, Apache 2.4, Python 3.13, Laravel 12 환경 구성

FROM rockylinux:9

# 시스템 업데이트 및 필수 패키지 설치
RUN dnf -y update && dnf -y install \
    httpd \
    httpd-devel \
    python3 \
    git \
    unzip \
    && dnf clean all

# EPEL 리포지토리 및 Remi 리포지토리 활성화 (PHP 최신 버전 설치를 위해)
RUN dnf -y install https://dl.fedoraproject.org/pub/epel/epel-release-latest-9.noarch.rpm \
    && dnf -y install https://rpms.remirepo.net/enterprise/remi-release-9.rpm \
    && dnf clean all

# PHP 8.4 설치 및 PHP 확장 모듈 설치
RUN dnf -y module install php:remi-8.4 \
    && dnf -y install php-cli php-fpm php-mysqlnd php-pdo php-pgsql php-mbstring php-xml php-bcmath \
    && dnf clean all

# 웹 루트 디렉토리 설정 및 파일 복사
RUN mkdir -p /var/www/html/public
WORKDIR /var/www/html
COPY . /var/www/html/

# Composer 설치 및 Laravel 설치
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader

# 환경 파일 복사 및 APP_KEY 생성
RUN cp .env.example .env

# Laravel 캐시 및 로그 디렉토리에 대한 권한 설정
# 이 부분은 웹 서버가 실행되는 daemon 계정이 접근 가능하도록 합니다.
RUN chown -R daemon:daemon /var/www/html
RUN chmod -R 775 /var/www/html/storage
RUN chmod -R 775 /var/www/html/bootstrap/cache

# APP_KEY 생성 (컨테이너 빌드 시 실행)
RUN php artisan key:generate

# Apache 및 PHP-FPM 연동 설정 파일 복사
COPY ./apache-httpd.conf /etc/httpd/conf/httpd.conf

# PHP-FPM PID 디렉토리 생성
RUN mkdir -p /run/php-fpm

# PHP-FPM 설정 파일 복사
COPY ./www.conf /etc/php-fpm.d/www.conf

# Apache 및 PHP-FPM 시작 스크립트 직접 생성 및 권한 부여
RUN echo '#!/bin/bash' > /usr/local/bin/start.sh \
    && echo 'php-fpm &' >> /usr/local/bin/start.sh \
    && echo '/usr/sbin/httpd -DFOREGROUND' >> /usr/local/bin/start.sh \
    && chmod +x /usr/local/bin/start.sh

# 포트 노출
EXPOSE 8080

CMD ["/usr/local/bin/start.sh"]