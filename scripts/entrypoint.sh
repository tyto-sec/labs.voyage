#!/bin/bash
set -euo pipefail

if ! id ops >/dev/null 2>&1; then
    useradd -m -s /bin/bash ops
fi

if ! id atendente >/dev/null 2>&1; then
    useradd -m -s /bin/bash atendente
fi

install -d -m 700 -o ops -g ops /home/ops/.ssh
install -m 600 -o ops -g ops /opt/lab/ssh/id_ed25519 /home/ops/.ssh/id_ed25519
install -m 644 -o ops -g ops /opt/lab/ssh/id_ed25519.pub /home/ops/.ssh/authorized_keys

install -d -m 700 -o atendente -g atendente /home/atendente/.ssh

install -m 600 -o root -g root /opt/lab/flag.txt /root/flag.txt

mkdir -p /var/backups
chmod 777 /var/backups
if [ ! -f /var/backups/LEIA-ME.txt ]; then
    printf 'Diretorio de backups automaticos.\n' > /var/backups/LEIA-ME.txt
    chmod 644 /var/backups/LEIA-ME.txt
fi

mkdir -p /var/log/apache2
rm -f /var/log/apache2/access.log /var/log/apache2/error.log
touch /var/log/apache2/access.log /var/log/apache2/error.log /var/log/apache2/php-error.log
chown root:adm /var/log/apache2/access.log /var/log/apache2/error.log
chmod 640 /var/log/apache2/access.log /var/log/apache2/error.log
chown www-data:adm /var/log/apache2/php-error.log
chmod 660 /var/log/apache2/php-error.log
usermod -aG adm www-data

chmod 644 /etc/cron.d/backup
cron

mkdir -p /run/sshd
/usr/sbin/sshd

exec apache2-foreground
