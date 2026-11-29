<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk | JajanYuk</title>
    @vite(['resources/css/metis/scss/main.scss', 'resources/js/metis/scripts/main.js'])
</head>
<body class="bg-body-tertiary">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <section class="card w-100" style="max-width: 440px" aria-labelledby="login-title">
            <div class="card-body p-4 p-md-5">
                <div class="mb-4">
                    <img src="{{ asset('assets/images/jajanyuk.png') }}" alt="" width="42" height="42" class="mb-3">
                    <h1 id="login-title" class="h3">Masuk ke JajanYuk</h1>
                    <p class="text-muted mb-0">Kelola tenant dan aktivitas kantin Anda.</p>
                </div>
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="username" autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata sandi</label>
                        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Masuk</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
