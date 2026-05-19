<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход в статистику</title>
    <style>
        :root { color-scheme: light; font-family: Arial, sans-serif; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f6f7fb; color: #111827; }
        main { width: min(380px, calc(100% - 32px)); background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 28px; box-shadow: 0 18px 40px rgb(15 23 42 / 8%); }
        h1 { margin: 0 0 20px; font-size: 24px; }
        label { display: block; margin-bottom: 8px; font-weight: 700; }
        input { width: 100%; box-sizing: border-box; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; font-size: 16px; }
        button { width: 100%; margin-top: 16px; border: 0; border-radius: 6px; padding: 12px 14px; background: #2563eb; color: #fff; font-weight: 700; cursor: pointer; }
        .error { margin: 10px 0 0; color: #b91c1c; font-size: 14px; }
    </style>
</head>
<body>
    <main>
        <h1>Статистика посещений</h1>
        <form method="post" action="{{ route('stats.login.submit') }}">
            @csrf
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" autocomplete="current-password" autofocus>
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
            <button type="submit">Войти</button>
        </form>
    </main>
</body>
</html>
