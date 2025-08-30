<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }

        .neon-border {
            border: 2px solid #00ffff;
            box-shadow: 0 0 10px #00ffff, 0 0 20px #00ffff;
        }

        .neon-button {
            background-color: #00ffff;
            color: #000;
            font-weight: bold;
            box-shadow: 0 0 10px #00ffff;
            transition: transform 0.2s ease-in-out;
        }

        .neon-button:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px #00ffff;
        }

        .neon-title {
            text-shadow: 0 0 10px #00ffff;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
        }
    </style>
</head>
<body>
    <div class="container mx-auto mt-20 max-w-xl">
        <h1 class="text-4xl fw-bold text-center neon-title mb-8">Send Last Name to Project B</h1>

        <div class="glass-card">
            <form method="POST" action="{{ route('send.last.name') }}">
                @csrf
                <div class="mb-4">
                    <label for="last_name" class="block text-lg mb-2">Last Name</label>
                    <input type="text" name="last_name" id="last_name"
                           class="form-control neon-border px-4 py-2 rounded w-full bg-transparent text-white placeholder-gray-400"
                           placeholder="Enter last name" required>
                </div>
                <button type="submit" class="neon-button w-full py-2 rounded">🚀 Send</button>
            </form>

            @if(session('response'))
                <div class="alert alert-success mt-4 text-center text-green-400 font-semibold">
                    {{ session('response') }}
                </div>
            @endif
        </div>
    </div>
</body>
</html>