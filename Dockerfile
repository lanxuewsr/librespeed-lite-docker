FROM adolfintel/speedtest

# 先删除原有文件
RUN rm -f /var/www/html/index.php /var/www/html/speedtest.js

# 复制修改后的文件
COPY html/index.php /var/www/html/
COPY html/speedtest.js /var/www/html/

# 设置正确的权限
RUN chown www-data:root /var/www/html/index.php /var/www/html/speedtest.js && \
    chmod 644 /var/www/html/index.php /var/www/html/speedtest.js

# 确保文件不会被覆盖
ENV OVERRIDE_FILES=false
