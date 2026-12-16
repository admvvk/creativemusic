# CreativeMusic dev

Стенд разработки CreativeMusic.fun на `dev.creativemusic.fun`.

## Состав

- `creativemusic-web` — Apache + PHP 8.2 (`php:8.2-apache`), корень сайта `public_html/`, порт на хосте `127.0.0.1:8080`.
- `creativemusic-db` — MariaDB 10.0.38 (как на хостинге), БД `user2976_prod_creativemusic`, пользователь `user2976_agent`.
- Внешний общий nginx (`nginx-webdev`) проксирует `dev.creativemusic.fun` на `creativemusic-web:80`.

## Запуск

```bash
docker compose up -d --build
docker compose ps
docker compose logs -f web db
```

## Доступ

- Сайт: `https://dev.creativemusic.fun` (самоподписанный сертификат).
- Локальная проверка в обход nginx: `http://127.0.0.1:8080/`.
- Параметры БД для приложения передаются через переменные окружения `DB_*` из `docker-compose.yml`; пароли хранятся в `.env` (не коммитить).
