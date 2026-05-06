<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Demo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; max-width: 700px; margin: 40px auto; padding: 0 16px; line-height: 1.6; color: #111827; }
        code { background: #f3f4f6; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
        .box { background: #f9fafb; padding: 16px; border-radius: 8px; border: 1px solid #e5e7eb; margin: 20px 0; }
        h1 { font-size: 22px; }
    </style>
</head>
<body>
    <h1>Demo-страница</h1>

    <p>Здесь подключён <code>tracker.js</code>. Каждый просмотр пишется в БД с
    IP, городом и устройством.</p>

    <p>Открой <a href="/dashboard" target="_blank">панель статистики</a> в
    другой вкладке и обнови эту страницу несколько раз.</p>

    <div class="box">
        Чтобы встроить счётчик на свой сайт, добавь перед <code>&lt;/body&gt;</code>:<br><br>
        <code>&lt;script src="{{ url('/tracker.js') }}" async&gt;&lt;/script&gt;</code>
    </div>

    <script src="/tracker.js" async></script>
</body>
</html>
