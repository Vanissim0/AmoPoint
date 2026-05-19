<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Статистика посещений</title>
    <style>
        :root { font-family: Arial, sans-serif; color: #111827; background: #f6f7fb; }
        body { margin: 0; }
        header { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px clamp(16px, 4vw, 48px); background: #fff; border-bottom: 1px solid #e5e7eb; }
        h1, h2, p { margin: 0; }
        h1 { font-size: clamp(24px, 3vw, 34px); }
        h2 { margin-bottom: 16px; font-size: 20px; }
        button { border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px 14px; background: #fff; cursor: pointer; }
        main { display: grid; gap: 24px; padding: 24px clamp(16px, 4vw, 48px); }
        .summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; }
        .metric, section { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; }
        .metric strong { display: block; margin-top: 8px; font-size: 30px; }
        .layout { display: grid; grid-template-columns: minmax(0, 1.4fr) minmax(280px, 0.8fr); gap: 24px; align-items: start; }
        .bar-row { display: grid; grid-template-columns: 56px minmax(0, 1fr) 44px; align-items: center; gap: 12px; margin: 8px 0; }
        .bar-track { height: 18px; background: #e5e7eb; border-radius: 5px; overflow: hidden; }
        .bar { height: 100%; min-width: 2px; background: #2563eb; }
        .pie { width: min(280px, 100%); aspect-ratio: 1; margin: 4px auto 20px; border-radius: 50%; background: conic-gradient({{ $pieGradient ?: '#e5e7eb 0deg 360deg' }}); }
        .legend { display: grid; gap: 10px; }
        .legend-item { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .legend-name { display: flex; align-items: center; gap: 8px; min-width: 0; }
        .swatch { width: 12px; height: 12px; border-radius: 3px; flex: 0 0 auto; }
        @media (max-width: 820px) { header { align-items: flex-start; flex-direction: column; } .layout { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header>
        <div>
            <h1>Статистика посещений</h1>
            <p>Уникальные визиты считаются по visitor_uid, который создает JS-счетчик.</p>
        </div>
        <form method="post" action="{{ route('stats.logout') }}">
            @csrf
            <button type="submit">Выйти</button>
        </form>
    </header>

    <main>
        <div class="summary">
            <div class="metric">
                <span>Уникальных посетителей</span>
                <strong>{{ $totalUniqueVisitors }}</strong>
            </div>
            <div class="metric">
                <span>Всего просмотров</span>
                <strong>{{ $totalPageViews }}</strong>
            </div>
        </div>

        <div class="layout">
            <section>
                <h2>Уникальные посещения по часам</h2>
                @foreach ($hourlyStats as $row)
                    <div class="bar-row">
                        <span>{{ $row['label'] }}</span>
                        <div class="bar-track">
                            <div class="bar" style="width: {{ ($row['count'] / $maxHourlyCount) * 100 }}%"></div>
                        </div>
                        <strong>{{ $row['count'] }}</strong>
                    </div>
                @endforeach
            </section>

            <section>
                <h2>Города</h2>
                <div class="pie" aria-label="Круговая диаграмма по городам"></div>
                <div class="legend">
                    @php($colors = ['#2563eb', '#16a34a', '#dc2626', '#ca8a04', '#7c3aed', '#0891b2', '#db2777', '#4b5563'])
                    @forelse ($cityStats as $index => $row)
                        <div class="legend-item">
                            <span class="legend-name">
                                <span class="swatch" style="background: {{ $colors[$index % count($colors)] }}"></span>
                                <span>{{ $row->city }}</span>
                            </span>
                            <strong>{{ $row->unique_visits }}</strong>
                        </div>
                    @empty
                        <p>Данных пока нет.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
</body>
</html>
