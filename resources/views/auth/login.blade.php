<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden"
    style="background: linear-gradient(to right, rgba(30,58,138,0.88), rgba(30,64,175,0.80), rgba(49,46,129,0.88));">

    {{-- Efek glow background seperti CTA --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-blue-300/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-md">
        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl overflow-hidden border border-white/20">
            
            {{-- Header --}}
            <div class="px-8 py-6 text-center"
                style="background: linear-gradient(to right, rgba(30,58,138,0.95), rgba(30,64,175,0.88), rgba(49,46,129,0.95));">

                {{-- LOGO SEKOLAH --}}
                <div class="w-24 h-24 bg-white rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg p-2">
                    <img src="http://127.0.0.1:8000/images/logo-CPI.png"
                         alt="Logo CPI"
                         class="w-full h-full object-contain rounded-full">
                </div>

                <h1 class="text-2xl font-bold text-white drop-shadow-md">Admin Panel</h1>
                <p class="mt-1 text-sm text-blue-100">Sekolah Smart</p>
            </div>

            {{-- Form LOGIN PUTIH --}}
            <div class="px-8 py-6 bg-white">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email
                        </label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            value="{{ old('email') }}"
                            required
                            autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg transition bg-white text-gray-800 @error('email') border-red-500 @enderror"
                            style="outline: none;"
                            onfocus="this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.25)'; this.style.borderColor='#3b82f6';"
                            onblur="this.style.boxShadow='none'; this.style.borderColor='#d1d5db';"
                            placeholder="admin@gmail.com"
                        >
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg transition bg-white text-gray-800 @error('password') border-red-500 @enderror"
                            style="outline: none;"
                            onfocus="this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.25)'; this.style.borderColor='#3b82f6';"
                            onblur="this.style.boxShadow='none'; this.style.borderColor='#d1d5db';"
                            placeholder="••••••••"
                        >
                    </div>

                    {{-- Remember --}}
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            id="remember"
                            class="w-4 h-4 border-gray-300 rounded"
                            style="accent-color: #1d4ed8;"
                        >
                        <label for="remember" class="ml-2 text-sm text-gray-700">
                            Ingat saya
                        </label>
                    </div>

                    {{-- Button --}}
                    <button 
                        type="submit"
                        class="w-full text-white font-semibold py-3 px-4 rounded-xl transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                        style="background: linear-gradient(to right, rgba(30,58,138,0.95), rgba(30,64,175,0.90), rgba(49,46,129,0.95));"
                    >
                        Masuk ke Dashboard
                    </button>
                </form>

                {{-- Back --}}
                <div class="mt-6 text-center">
                    <a href="{{ route('home') }}" 
                       class="text-sm font-medium transition"
                       style="color: #1d4ed8;"
                       onmouseover="this.style.color='#1e3a8a'"
                       onmouseout="this.style.color='#1d4ed8'">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <p class="text-center text-sm mt-6 text-blue-100">
            © {{ date('Y') }} Sekolah Smart.
        </p>
    </div>
</body>
</html>