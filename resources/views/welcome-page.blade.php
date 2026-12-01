<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laravel Interview</title>
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; }
        #loader {
            position: fixed; inset: 0; background: #ffffff;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            z-index: 9999; transition: opacity 0.4s ease, visibility 0.4s ease;
        }
        #loader.hidden { opacity: 0; visibility: hidden; }
        .spinner {
            width: 44px; height: 44px; border: 4px solid #e5e7eb;
            border-top-color: #2563eb; border-radius: 50%;
            animation: spin 0.8s linear infinite; margin-bottom: 12px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .login-wrapper {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: #fff; padding: 2rem; border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08); width: 100%; max-width: 380px;
        }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.4rem; font-weight: 600; font-size: 0.9rem; }
        input {
            width: 100%; padding: 0.6rem; border: 1px solid #d1d5db;
            border-radius: 6px; box-sizing: border-box;
        }
        button {
            width: 100%; padding: 0.7rem; background: #2563eb; color: #fff;
            border: none; border-radius: 6px; font-weight: 600; cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .error { color: #dc2626; font-size: 0.85rem; margin-top: 0.25rem; }
    </style>
</head>
<body>

    <!-- Loading Overlay -->
    <div id="loader">
        <div class="spinner"></div>
        <p id="loader-text">Loading...</p>
    </div>

    <!-- Login Form -->
    <div class="login-wrapper">
        <div class="login-card">
            <h2 style="margin-top: 0;">Sign In</h2>

            <form id="login-form" method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit">Login</button>
            </form>
        </div>
    </div>

    <script>
        const loader = document.getElementById('loader');
        const loaderText = document.getElementById('loader-text');

        // Hide initial loading screen after page loads
        window.addEventListener('load', () => {
            setTimeout(() => {
                loader.classList.add('hidden');
            }, 800); // 0.8s smooth reveal
        });

        // Show loader again when submitting login to go to Dashboard
        document.getElementById('login-form').addEventListener('submit', () => {
            loaderText.textContent = 'Redirecting to Dashboard...';
            loader.classList.remove('hidden');
        });
    </script>

</body>
</html>
