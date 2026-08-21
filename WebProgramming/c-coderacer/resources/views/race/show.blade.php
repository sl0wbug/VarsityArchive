<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Racing: {{ $program->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .correct { color: #4ade80; }
        .incorrect { color: #f87171; background-color: #451a1a; }
        .current { border-bottom: 2px solid #6366f1; }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen p-8">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('race.index') }}" class="text-indigo-400 hover:underline">&larr; Back to Selection</a>
            <h1 class="text-2xl font-bold">{{ $program->title }}</h1>
        </div>

        <!-- Code Display Box -->
        <pre id="codeDisplay" class="bg-gray-800 p-6 rounded-lg text-lg font-mono leading-relaxed whitespace-pre-wrap mb-4 border border-gray-700"></pre>

        <!-- Hidden Typing Input -->
        <textarea id="typingInput" class="w-full bg-gray-800 text-white p-4 font-mono rounded-lg border border-gray-700 focus:outline-none focus:border-indigo-500" rows="6" placeholder="Start typing here..."></textarea>

        <!-- Stats -->
        <div class="flex gap-6 mt-6">
            <div class="bg-gray-800 p-4 rounded-lg flex-1 text-center">
                <span class="block text-gray-400 text-sm">WPM</span>
                <span id="wpm" class="text-3xl font-bold text-indigo-400">0</span>
            </div>
            <div class="bg-gray-800 p-4 rounded-lg flex-1 text-center">
                <span class="block text-gray-400 text-sm">Accuracy</span>
                <span id="accuracy" class="text-3xl font-bold text-emerald-400">100%</span>
            </div>
            <div class="bg-gray-800 p-4 rounded-lg flex-1 text-center">
                <span class="block text-gray-400 text-sm">Time</span>
                <span id="timer" class="text-3xl font-bold text-amber-400">0s</span>
            </div>
        </div>
    </div>

    <script>
        const targetCode = @json($program->code);
        const codeDisplay = document.getElementById('codeDisplay');
        const typingInput = document.getElementById('typingInput');
        const wpmDisplay = document.getElementById('wpm');
        const accuracyDisplay = document.getElementById('accuracy');
        const timerDisplay = document.getElementById('timer');

        let startTime = null;
        let timerInterval = null;
        let totalKeystrokes = 0;

        // Track total keypresses (excluding backspace/modifier keys)
        typingInput.addEventListener('keydown', (e) => {
            if (e.key.length === 1 || e.key === 'Enter') {
                totalKeystrokes++;
            }
        });

        function renderCode() {
            const inputVal = typingInput.value;
            let html = '';
            let uncorrectedErrors = 0;

            for (let i = 0; i < targetCode.length; i++) {
                const char = targetCode[i];
                if (i < inputVal.length) {
                    if (inputVal[i] === char) {
                        html += `<span class="correct">${escapeHtml(char)}</span>`;
                    } else {
                        html += `<span class="incorrect">${escapeHtml(char)}</span>`;
                        uncorrectedErrors++;
                    }
                } else if (i === inputVal.length) {
                    html += `<span class="current">${escapeHtml(char)}</span>`;
                } else {
                    html += `<span>${escapeHtml(char)}</span>`;
                }
            }

            codeDisplay.innerHTML = html;

            // Timer Initialization
            if (inputVal.length > 0 && !startTime) {
                startTime = new Date();
                timerInterval = setInterval(updateStats, 1000);
            }

            // Real-time Accuracy Calculation
            if (totalKeystrokes > 0) {
                const correctChars = inputVal.split('').filter((char, index) => char === targetCode[index]).length;
                const accuracy = Math.max(0, Math.round((correctChars / totalKeystrokes) * 100));
                accuracyDisplay.innerText = `${accuracy}%`;
            } else {
                accuracyDisplay.innerText = `100%`;
            }

            // Completion check
            if (inputVal.length >= targetCode.length) {
                clearInterval(timerInterval);
                typingInput.disabled = true;
                updateStats();
            }
        }

        function updateStats() {
            if (!startTime) return;
            const elapsedTime = Math.max((new Date() - startTime) / 1000, 1);
            timerDisplay.innerText = `${Math.floor(elapsedTime)}s`;

            const wordsTyped = typingInput.value.length / 5;
            const wpm = Math.round((wordsTyped / elapsedTime) * 60) || 0;
            wpmDisplay.innerText = wpm;
        }

        function escapeHtml(str) {
            return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/\n/g, "<br>");
        }

        typingInput.addEventListener('input', renderCode);
        renderCode();
    </script>
</body>
</html>