<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Content Studio — Laravel VPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="mb-8 text-center">
            <span class="bg-indigo-500/20 text-indigo-300 text-xs font-semibold px-3 py-1 rounded-full border border-indigo-500/30">
                Ubuntu VPS • Nginx • PHP 8.5 • MySQL
            </span>
            <h1 class="text-3xl font-bold mt-3 bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">
                AI Генератор Идей & Контента v 2.0
            </h1>
            <p class="text-slate-400 text-sm mt-1">Введи любую тему — нейросеть сгенерирует текст и сохранит в базу MySQL</p>
        </div>

        @if($errors->any())
            <div class="bg-red-950/60 border border-red-500/50 text-red-200 p-4 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('generate') }}" method="POST" class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-xl mb-10">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-2">Стиль генерации</label>
                <select name="style" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-slate-100 focus:outline-none focus:border-indigo-500">
                    <option value="Дерзкий пост для Telegram-канала с эмодзи">🔥 Дерзкий пост для Telegram</option>
                    <option value="Бизнес-идея стартапа с монетизацией за 3 шага">🚀 Идея стартапа</option>
                    <option value="Объяснение сложной темы простыми словами с юмором">🧠 Объясни как для чайников</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-300 mb-2">О чём пишем?</label>
                <textarea name="prompt" rows="3" required placeholder="Например: Почему программисты пьют много кофе..."
                    class="w-full bg-slate-800 border border-slate-700 rounded-xl p-4 text-slate-100 focus:outline-none focus:border-indigo-500"></textarea>
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 transition font-semibold py-3 rounded-xl shadow-lg shadow-indigo-600/20">
                ⚡ Сгенерировать через GPT
            </button>
        </form>

        <h2 class="text-lg font-semibold text-slate-300 mb-4">История генераций из базы данных ({{ $items->count() }})</h2>
        <div class="space-y-4">
            @forelse($items as $item)
                <div class="bg-slate-900/70 border border-slate-800 p-5 rounded-2xl">
                    <div class="flex justify-between items-center text-xs text-slate-400 mb-2">
                        <span class="text-indigo-400 font-medium">{{ $item->style }}</span>
                        <span>{{ $item->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-200 mb-3">Запрос: «{{ $item->prompt }}»</p>
                    <div class="text-slate-300 text-sm whitespace-pre-line bg-slate-950/60 p-4 rounded-xl border border-slate-800/80">{{ $item->result }}</div>
                </div>
            @empty
                <p class="text-slate-500 text-sm text-center py-6">Пока пусто. Сгенерируй первый пост выше!</p>
            @endforelse
        </div>
    </div>
</body>
</html>
