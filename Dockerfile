FROM php:8.2-apache

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update \
    && apt-get install -y --no-install-recommends cron openssh-server openssh-client procps \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install mysqli

COPY app/php.ini /usr/local/etc/php/conf.d/99-lab.ini
COPY app/apache.conf /etc/apache2/sites-available/000-default.conf
COPY app/*.php /var/www/html/
COPY app/assets /var/www/html/assets
COPY files/flag.txt /opt/lab/flag.txt
COPY scripts/entrypoint.sh /usr/local/bin/lab-entrypoint
COPY scripts/sshd-lab.conf /etc/ssh/sshd_config.d/99-lab.conf

RUN mkdir -p /opt/lab/ssh \
    && ssh-keygen -t ed25519 -N '' -C 'ops@voyage.local' -f /opt/lab/ssh/id_ed25519 \
    && chmod 700 /opt/lab/ssh \
    && chmod 600 /opt/lab/ssh/id_ed25519 \
    && chmod 644 /opt/lab/ssh/id_ed25519.pub \
    && chmod +x /usr/local/bin/lab-entrypoint \
    && echo '* * * * * root cd /var/backups && tar czf backup.tar.gz *' > /etc/cron.d/backup \
    && chmod 644 /etc/cron.d/backup \
    && mkdir -p /run/sshd /var/backups /var/log/apache2 \
    && ssh-keygen -A \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80 22

ENTRYPOINT ["/usr/local/bin/lab-entrypoint"]
