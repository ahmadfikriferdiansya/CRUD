<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gymove</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-[#F8F9FD] min-h-screen flex items-center justify-center p-4 md:p-8">

    <div class="w-full max-w-[1000px] min-h-[600px] grid md:grid-cols-2 bg-white rounded-[40px] shadow-2xl overflow-hidden animate__animated animate__zoomIn">
        
        <div class="hidden md:flex bg-indigo-600 p-12 flex-col justify-between text-white relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-10 animate__animated animate__fadeInLeft">
                    <div class="bg-white p-2 rounded-xl text-indigo-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h1 class="text-3xl font-extrabold tracking-tight">Gymove.</h1>
                </div>
                <h2 class="text-4xl font-bold leading-tight animate__animated animate__fadeInUp animate__delay-1s">
                    Start your journey to a <span class="text-indigo-200">healthier lifestyle</span> today.
                </h2>
            </div>
            
            <p class="relative z-10 text-indigo-100 text-sm opacity-80 animate__animated animate__fadeInUp animate__delay-1s">
                © 2026 Gymove Fitness. <br> Monitoring fitness jadi lebih mudah dan terukur.
            </p>
            
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-indigo-500 rounded-full opacity-50"></div>
            <div class="absolute top-10 right-10 w-20 h-20 bg-indigo-400 rounded-full opacity-30"></div>
        </div>

        <div class="p-10 md:p-16 flex flex-col justify-center bg-white">
            <div class="mb-10 animate__animated animate__fadeInRight">
                <h3 class="text-3xl font-extrabold text-[#2D3142] mb-2">Welcome Back!</h3>
                <p class="text-gray-400 font-medium">Please enter your details to sign in.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-2xl text-sm font-bold animate__animated animate__shakeX">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf 

                <div class="animate__animated animate__fadeInUp animate__delay-1s">
                    <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Email Address</label>
                    <input type="email" name="email" required placeholder="example@mail.com" 
                        class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none"
                        value="{{ old('email') }}">
                </div>

                <div class="animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="flex justify-between mb-2">
                        <label class="block text-sm font-bold text-gray-700 uppercase tracking-wide">Password</label>
                    </div>
                    <input type="password" name="password" required placeholder="••••••••" 
                        class="w-full px-5 py-4 bg-gray-50 border border-transparent rounded-2xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none">
                </div>

                <button type="submit" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg shadow-lg shadow-indigo-200 hover:bg-indigo-700 transform hover:-translate-y-1 transition-all active:scale-95 animate__animated animate__fadeInUp animate__delay-1s">
                    Sign In
                </button>
            </form>

            <p class="text-center mt-10 text-gray-500 font-medium animate__animated animate__fadeIn">
                Don't have an account? <a href="/register" class="text-indigo-600 font-bold hover:underline">Sign up</a>
            </p>
        </div>
    </div>

</body>
</html>