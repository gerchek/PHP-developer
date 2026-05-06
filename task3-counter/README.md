# Задание 3 — счётчик посещений

Laravel 12 + SQLite, аутентификация, два графика на Chart.js. Трекер на
чистом JS подключается к любой странице и шлёт данные на бэк.

## Запуск

```sh
cp .env.example .env   # обязательно: задать ADMIN_PASSWORD под себя
docker compose up -d --build
```

- http://localhost:8001/login — вход
- http://localhost:8001/dashboard — статистика (под авторизацией)
- http://localhost:8001/demo — пример страницы со встроенным трекером
- http://localhost:8001/tracker.js — сам скрипт

## Конфиг

| переменная | назначение |
|---|---|
| `ADMIN_EMAIL`    | логин админа (по умолчанию `admin@example.com`) |
| `ADMIN_NAME`     | имя админа |
| `ADMIN_PASSWORD` | пароль админа — поменять перед деплоем! |
| `GEO_API_URL`    | endpoint серверной гео-привязки по IP |

`DatabaseSeeder` использует `updateOrCreate` по `ADMIN_EMAIL`, поэтому
смена пароля в `.env` + `docker compose up -d` (без `-v`) мгновенно
обновит существующего админа.

## Что и как

**Сбор данных.** На клиенте `tracker.js` достаёт IP и город через
`https://ipapi.co/json/` (CORS, бесплатно, без ключа), тип устройства/
браузер/ОС определяет регулярками по `navigator.userAgent`. Всё
отправляется через `navigator.sendBeacon` на `POST /api/track`. Если
геозапрос упал (адблок, лимит) — трекер всё равно отстреливается, бэк
дополняет недостающие поля сам (IP из заголовков, гео через внешний API).

**Хранение.** Таблица `visits` в SQLite — миграция в
`database/migrations/...create_visits_table.php`. Поля: ip, city, country,
device_type, browser, os, user_agent, page_url, referrer, visited_at.

**Авторизация.** Стандартный `auth`-middleware Laravel + сессии,
дефолтный пользователь сидится в `DatabaseSeeder`. Пути `/dashboard` и
`/api/stats/*` под `auth`.

**Графики.** На дашборде:
- горизонтальный bar по часам (X — количество уникальных IP, Y — время),
- pie по городам (топ-10).

Данные тянутся через `/api/stats/hourly`, `/api/stats/cities`,
`/api/stats/summary`.

**CSRF и CORS.** `/api/track` исключён из CSRF в `bootstrap/app.php` —
снипет вызывают со сторонних доменов, CSRF-куки им недоступны. Дефолтный
CORS Laravel разрешает `api/*` со всех источников.
