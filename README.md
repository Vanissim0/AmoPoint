# AmoPoint test task

Laravel-проект для тестового задания PHP-разработчика.

## Что реализовано

- Консольная команда `jokes:fetch`, которая получает случайную шутку из `https://official-joke-api.appspot.com/random_joke` и сохраняет результат в таблицу `api_records`.
- Планировщик Laravel запускает команду каждые 5 минут: `Schedule::command('jokes:fetch')->everyFiveMinutes()`.
- JSON route `GET /api/jokes`, который возвращает массив записей из `api_records`.
- JS-файл `public/js/type-fields-filter.js` для страницы `http://test.amopoint-dev.ru/testzz/testlist.html`.
- Дополнительное задание: счетчик посещений `public/js/visit-counter.js`, endpoint `POST /api/visits`, хранение в SQLite и защищенная страница `/stats`.

## Запуск локально

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Пароль для страницы статистики задается в `.env`:

```env
STATS_PASSWORD=amopoint
```

## API-команда

Разовый запуск:

```bash
php artisan jokes:fetch
```

Запуск планировщика локально:

```bash
php artisan schedule:work
```

Для продакшена достаточно добавить cron, который каждую минуту вызывает Laravel scheduler:

```cron
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

## JSON route

```http
GET /api/jokes
```

Возвращает записи таблицы в JSON:

```json
[
  {
    "id": 1,
    "source": "official-joke-api",
    "external_id": 42,
    "type": "general",
    "setup": "...",
    "punchline": "...",
    "payload": {},
    "fetched_at": "2026-05-18T20:20:00.000000Z",
    "created_at": "2026-05-18T20:20:00.000000Z"
  }
]
```

## JS для поля "Тип"

Файл: `public/js/type-fields-filter.js`.

Подключение к странице:

```html
<script src="/js/type-fields-filter.js"></script>
```

Сниппет для консоли браузера:

```js
fetch('/js/type-fields-filter.js').then(r => r.text()).then(eval);
```

Алгоритм:

1. Находит управляющее поле `name="type_val"`.
2. Берет выбранное значение, например `1`.
3. Обходит элементы с атрибутом `name`.
4. Для каждого поля проверяет `field.name.indexOf(selectedValue) !== -1`.
5. Скрывает или показывает ближайший контейнер поля, на тестовой странице это `<p>`.

Аналоги, которые не выбраны:

- Захардкодить соответствие `1 -> [input_1, button_12]`. Это быстрее для одной страницы, но плохо расширяется.
- Использовать jQuery, который уже подключен на странице. Для задачи достаточно чистого DOM API, поэтому внешняя зависимость не нужна.
- Искать совпадение регулярным выражением по частям имени. В условии требуется именно наличие выбранного значения в `name`, поэтому обычный `indexOf` проще и прозрачнее.

## Счетчик посещений

Файл: `public/js/visit-counter.js`.

Пример подключения на любом сайте:

```html
<script>
window.AmoPointVisitCounter = {
  endpoint: 'https://your-domain.example/api/visits'
};
</script>
<script src="https://your-domain.example/js/visit-counter.js" async></script>
```

Скрипт:

- создает стабильный `visitor_uid` в `localStorage`;
- определяет устройство по `navigator.userAgent`;
- получает IP и город через `https://ipapi.co/json/`;
- отправляет данные на сервер через `navigator.sendBeacon` или `fetch`.

Страница статистики:

```http
GET /stats
```

Она защищена простой сессионной авторизацией и показывает:

- горизонтальный график уникальных посещений по часам;
- круговую диаграмму уникальных посещений по городам;
- общее число уникальных посетителей и просмотров.
