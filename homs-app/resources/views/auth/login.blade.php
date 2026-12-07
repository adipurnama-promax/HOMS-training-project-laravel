<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — HOMS</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(130deg, #102f28, #205b48);
            display: grid;
            place-items: center;
        }

        .login-card {
            width: min(440px, calc(100% - 2rem));
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 30px 90px #0004;
        }

        .btn-primary {
            background: #1e5a49;
            border-color: #1e5a49;
        }

        .btn-primary:hover {
            background: #164638;
            border-color: #164638;
        }

        .password-toggle {
            min-width: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            border-color: #dee2e6;
            color: #475467;
        }

        .password-toggle:hover,
        .password-toggle:focus {
            background: #f3f6f5;
            color: #164638;
            border-color: #9eaaa5;
        }

        .password-toggle svg {
            width: 21px;
            height: 21px;
        }
    </style>
</head>

<body>
    <main class="card login-card p-4 p-md-5">
        <div class="text-uppercase small fw-bold text-success mb-2">
            Hospital Operations
        </div>

        <h1 class="h3 fw-bold mb-1">Masuk ke HOMS</h1>
        <p class="text-secondary mb-4">
            Gunakan akun internal yang dibuat administrator.
        </p>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input
                    class="form-control form-control-lg"
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Kata sandi</label>

                <div class="input-group input-group-lg">
                    <input
                        class="form-control"
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        class="btn password-toggle"
                        type="button"
                        id="togglePassword"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                        title="Tampilkan kata sandi"
                    >
                        <svg
                            id="iconShowPassword"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                            <circle cx="12" cy="12" r="3" />   </svg>

                        <svg
                            id="iconHidePassword"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                            hidden
                        >
                            <path d="M3 3l18 18" />
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                            <path d="M9.9 5.2A11.8 11.8 0 0 1 12 5c6.5 0 10 7 10 7a16.4 16.4 0 0 1-4.1 4.9" />
                            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.3 0 2.5-.3 3.6-.7" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox" name="remember"
                    id="remember"
                    value="1"
                >
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                Masuk
            </button>
        </form>

        <p class="text-secondary small mt-4 mb-0">
            Untuk akses publik, pindai QR area atau buka tautan laporan yang diberikan.
        </p>
    </main>

    <script>
        (() => {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const showIcon = document.getElementById('iconShowPassword');
            const hideIcon = document.getElementById('iconHidePassword');

            if (!passwordInput || !toggleButton || !showIcon || !hideIcon) {
                return;
            }

            toggleButton.addEventListener('click', () => {
                const shouldReveal = passwordInput.type === 'password';
                passwordInput.type = shouldReveal ? 'text' : 'password';
                showIcon.hidden = shouldReveal;
                hideIcon.hidden = !shouldReveal;

                const label = shouldReveal
                    ? 'Sembunyikan kata sandi'
                    : 'Tampilkan kata sandi';

                toggleButton.setAttribute('aria-label', label);
                toggleButton.setAttribute('title', label);
                toggleButton.setAttribute('aria-pressed', String(shouldReveal));
                passwordInput.focus({ preventScroll: true });
            });
        })();
    </script>
</body>
</html>
