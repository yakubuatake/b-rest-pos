<x-guest-layout>

    @if (session('status'))
        <div class="session-message">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>

            <input
                id="email"
                class="form-input"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email address"
                required
                autofocus
                autocomplete="username"
            >

            @if ($errors->get('email'))
                <div class="form-error">
                    @foreach ($errors->get('email') as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>

            <div class="password-wrap">
                <input
                    id="password"
                    class="form-input"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >

                <button
                    type="button"
                    class="show-password"
                    onclick="toggleLoginPassword()"
                    id="passwordToggle"
                >
                    Show
                </button>
            </div>

            @if ($errors->get('password'))
                <div class="form-error">
                    @foreach ($errors->get('password') as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="login-options">
            <label for="remember_me" class="remember-label">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                >
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a class="forgot-link" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="login-button">
            SIGN IN TO B-REST POS
        </button>
    </form>

    <script>
        function toggleLoginPassword() {
            const password = document.getElementById('password');
            const button = document.getElementById('passwordToggle');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Hide';
            } else {
                password.type = 'password';
                button.textContent = 'Show';
            }
        }
    </script>

</x-guest-layout>