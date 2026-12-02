<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }</style>
</head>
<body class="min-h-screen flex flex-col justify-between items-center p-4 sm:p-6 bg-gray-50 text-gray-900 antialiased">

    @if ($errors->any())
        <div class="fixed top-5 right-5 z-50 bg-gray-900 text-white px-5 py-3 rounded-lg shadow-lg text-sm font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="w-full flex-grow flex items-center justify-center py-8">
        <div class="w-full max-w-[440px]">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Daftar Akun</h1>
                    <p class="text-xs text-gray-600 mt-2">Buat akun pelanggan untuk mulai booking</p>
                </div>

                <div class="border-b border-gray-100 my-4"></div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-900 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black transition-colors">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-900 mb-1.5">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black transition-colors">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-900 mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black transition-colors">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-900 mb-1.5">Password</label>
                        <input type="password" name="password" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black transition-colors">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-900 mb-1.5">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black focus:border-black transition-colors">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-black hover:bg-gray-800 text-white font-medium py-2.5 px-4 rounded-md text-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-black">
                            Daftar
                        </button>
                    </div>
                </form>

                <div class="border-b border-gray-100 my-6"></div>

                <div class="text-center text-xs text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-gray-900 hover:underline">Login di sini</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 text-center text-xs font-semibold tracking-widest text-gray-500 uppercase">
        BarberShop
    </footer>
</body>
</html>
