<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>B-REST POS | Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f7f2;
            color: #173b27;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            background:
                radial-gradient(circle at 10% 10%, rgba(34,197,94,.12), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(22,101,52,.10), transparent 30%),
                #f1f7f2;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(20, 65, 38, .13);
        }

        .login-brand {
            background: linear-gradient(145deg, #14532d, #166534 55%, #15803d);
            color: #fff;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-brand::before,
        .login-brand::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
        }

        .login-brand::before {
            width: 350px;
            height: 350px;
            right: -150px;
            top: -120px;
        }

        .login-brand::after {
            width: 270px;
            height: 270px;
            left: -130px;
            bottom: -100px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            width: 82px;
            height: 82px;
            border-radius: 22px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 13px;
            margin-bottom: 35px;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        .brand-logo svg {
            width: 100%;
            height: 100%;
        }

        .brand-small {
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 12px;
            font-weight: 700;
            color: #bbf7d0;
            margin-bottom: 14px;
        }

        .brand-title {
            font-size: clamp(30px, 4vw, 43px);
            line-height: 1.15;
            font-weight: 800;
            margin: 0 0 18px;
            color: #fff;
        }

        .brand-description {
            color: #dcfce7;
            font-size: 15px;
            line-height: 1.8;
            max-width: 390px;
        }

        .brand-features {
            margin-top: 35px;
            display: grid;
            gap: 15px;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #f0fdf4;
            font-size: 14px;
        }

        .feature-check {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: rgba(255,255,255,.17);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .brand-footer {
            color: #bbf7d0;
            font-size: 12px;
            letter-spacing: .5px;
        }

        .login-form-side {
            padding: 55px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .mobile-brand {
            display: none;
        }

        .login-heading {
            font-size: 30px;
            font-weight: 800;
            color: #173b27;
            margin: 0 0 9px;
        }

        .login-subheading {
            color: #718078;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 32px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #294c36;
            margin-bottom: 9px;
        }

        .form-input {
            width: 100%;
            height: 51px;
            border: 1px solid #dce8df;
            border-radius: 11px;
            padding: 0 15px;
            outline: none;
            background: #fbfdfb;
            color: #173b27;
            font-size: 14px;
            transition: .2s;
        }

        .form-input:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 4px rgba(22,163,74,.10);
            background: #fff;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap .form-input {
            padding-right: 75px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #15803d;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .session-message {
            background: #ecfdf5;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 4px 0 25px;
            flex-wrap: wrap;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64756a;
            font-size: 13px;
            cursor: pointer;
        }

        .remember-label input {
            accent-color: #15803d;
            width: 16px;
            height: 16px;
        }

        .forgot-link {
            color: #15803d;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, #166534, #16a34a);
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(22,101,52,.20);
            transition: .2s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(22,101,52,.25);
        }

        .login-security {
            text-align: center;
            margin-top: 25px;
            color: #94a39a;
            font-size: 11px;
            line-height: 1.6;
        }

        .login-security span {
            color: #15803d;
            font-weight: bold;
        }

        @media (max-width: 760px) {
            .login-page {
                padding: 15px;
            }

            .login-container {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: auto;
            }

            .login-brand {
                display: none;
            }

            .login-form-side {
                padding: 35px 25px;
            }

            .mobile-brand {
                display: flex;
                align-items: center;
                gap: 13px;
                margin-bottom: 35px;
            }

            .mobile-brand .brand-logo {
                width: 57px;
                height: 57px;
                margin: 0;
                border: 1px solid #e1eee4;
            }

            .mobile-brand-name {
                font-weight: 800;
                font-size: 15px;
                color: #14532d;
            }

            .mobile-brand-sub {
                color: #718078;
                font-size: 10px;
                margin-top: 4px;
                letter-spacing: 1px;
            }

            .login-heading {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
    <main class="login-page">
        <div class="login-container">

            <section class="login-brand">
                <div class="brand-content">
                    <div class="brand-logo">
                        <x-application-logo />
                    </div>

                    <div class="brand-small">Welcome to</div>

                    <h1 class="brand-title">
                        B-REST<br>
                        PROVISION CENTER
                    </h1>

                    <p class="brand-description">
                        Your reliable shop management and point-of-sale system.
                        Manage sales, products, inventory and business activities
                        from one simple platform.
                    </p>

                    <div class="brand-features">
                        <div class="brand-feature">
                            <span class="feature-check">✓</span>
                            Easy and fast sales management
                        </div>

                        <div class="brand-feature">
                            <span class="feature-check">✓</span>
                            Smart inventory and stock control
                        </div>

                        <div class="brand-feature">
                            <span class="feature-check">✓</span>
                            Business reports and records
                        </div>
                    </div>
                </div>

                <div class="brand-footer">
                    B-REST POS &nbsp; | &nbsp; BUSINESS MANAGEMENT SYSTEM
                </div>
            </section>

            <section class="login-form-side">

                <div class="mobile-brand">
                    <div class="brand-logo">
                        <x-application-logo />
                    </div>

                    <div>
                        <div class="mobile-brand-name">B-REST PROVISION CENTER</div>
                        <div class="mobile-brand-sub">POINT OF SALE SYSTEM</div>
                    </div>
                </div>

                <h2 class="login-heading">Welcome Back!</h2>

                <p class="login-subheading">
                    Sign in to your account to continue to B-REST POS.
                </p>

                {{ $slot }}

                <div class="login-security">
                    <span>●</span> Secure staff access
                    <br>
                    B-REST PROVISION CENTER
                </div>
            </section>
        </div>
    </main>
</body>
</html>