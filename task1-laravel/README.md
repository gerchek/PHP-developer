# Задание 1

Laravel 12, SQLite. Команда `jokes:fetch` тянет шутки с
`official-joke-api.appspot.com` и пишет в таблицу `jokes`. Расписание —
каждые 5 минут (см. `routes/console.php`). Маршрут `GET /jokes` отдаёт массив.

## Запуск

```sh
cp .env.example .env   # один раз, под себя
docker compose up -d --build
```

- http://localhost:8000/jokes — JSON со всеми сохранёнными шутками
- `docker exec task1-app php artisan jokes:fetch` — дёрнуть вручную
- `docker logs -f task1-scheduler` — видно, как тикает планировщик

## Конфиг

Все настройки через `.env`:

| переменная | назначение |
|---|---|
| `JOKES_API_URL` | endpoint, откуда команда тянет шутки |
