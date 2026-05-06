<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — Счётчик посещений</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; background: #f5f5f7; margin: 0;
               display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: #fff; padding: 32px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.08); width: 360px; }
        h1 { margin: 0 0 20px; font-size: 22px; }
        label { display: block; margin: 12px 0 6px; font-size: 14px; color: #444; }
        input[type=email], input[type=password] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        button { width: 100%; margin-top: 18px; padding: 11px; background: #2563eb; color: #fff; border: 0; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
        button:hover { background: #1d4ed8; }
        .err { color: #b91c1c; font-size: 13px; margin-top: 8px; }
        .hint { margin-top: 14px; font-size: 12px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
<form class="card" method="POST" action="/login">
    @csrf
    <h1>Вход в панель статистики</h1>

    <label for="email">E-mail</label>
    <input id="email" name="email" type="email" value="{{ old('email', 'admin@example.com') }}" required autofocus>

    <label for="password">Пароль</label>
    <input id="password" name="password" type="password" required>

    @if ($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <button type="submit">Войти</button>

    <div class="hint">Дефолтные учётки: <code>admin@example.com</code> / <code>admin123</code></div>
</form>
</body>
</html>
