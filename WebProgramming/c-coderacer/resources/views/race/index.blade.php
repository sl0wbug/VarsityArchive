<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C-CodeRacer - Select Program</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold mb-2 text-indigo-400">C-CodeRacer 🏎️</h1>
        <p class="text-gray-400 mb-8">Select a C program to start typing speed test:</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($programs as $program)
                <a href="{{ route('race.show', $program) }}" 
                   class="block p-6 bg-gray-800 border border-gray-700 rounded-lg hover:border-indigo-500 transition">
                    <div class="flex justify-between items-center mb-2">
                        <h2 class="text-xl font-semibold text-white">{{ $program->title }}</h2>
                        <span class="px-2 py-1 text-xs rounded bg-indigo-900 text-indigo-200">
                            {{ $program->difficulty }}
                        </span>
                    </div>
                    <p class="text-gray-400 text-sm font-mono truncate">{{ $program->code }}</p>
                </a>
            @endforeach
        </div>
    </div>
</body>
</html>