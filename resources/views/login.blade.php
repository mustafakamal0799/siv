<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Login | Taka Access</title>
    <!-- Bootstrap 5 + Icons + Flatpickr (kept for potential extensions) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        /* ----- GLOBAL RESET & SIMPLE MODERN TOUCH ----- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, 'Segoe UI', 'Roboto', 'Helvetica Neue', sans-serif;
            background: linear-gradient(145deg, #f6f9fc 0%, #eef2f5 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        /* main container – subtle animation, clean centered */
        .login-wrapper {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: fadeSlideUp 0.4s ease-out;
        }

        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(12px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* card: softer shadow, rounded, clean border */
        .login-card {
            max-width: 26rem;
            width: 100%;
            background: #ffffff;
            border-radius: 2rem;
            border: none;
            box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .login-card:hover {
            box-shadow: 0 24px 42px -16px rgba(0, 0, 0, 0.12);
        }

        /* header with logo area – breathing space */
        .card-header-custom {
            padding: 2rem 2rem 0.5rem 2rem;
            text-align: center;
            background: transparent;
            border-bottom: none;
        }

        .logo {
            max-width: 220px;
            width: 80%;
            height: auto;
            display: inline-block;
            transition: transform 0.2s;
        }

        /* body form spacing */
        .card-body-custom {
            padding: 1.5rem 2rem 1rem 2rem;
        }

        /* input fields: modern, rounded, soft focus */
        .form-input {
            width: 100%;
            padding: 0.85rem 1rem;
            font-size: 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            background-color: #ffffff;
            transition: all 0.2s ease;
            outline: none;
            color: #1e293b;
        }

        .form-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        /* input group wrapper for password toggle */
        .password-group {
            position: relative;
            width: 100%;
        }

        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            background: white;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #3b82f6;
        }

        /* button: clean, gradient accent */
        .btn-login {
            background: #1e293b;
            border: none;
            padding: 0.85rem 1rem;
            font-weight: 600;
            font-size: 1rem;
            border-radius: 2rem;
            transition: all 0.2s;
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            width: 100%;
        }

        .btn-login:hover {
            background: #0f172a;
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08);
        }

        .btn-login:active {
            transform: translateY(1px);
        }

        /* footer card */
        .card-footer-custom {
            background: transparent;
            border-top: none;
            padding: 0rem 2rem 2rem 2rem;
            text-align: center;
        }

        /* alert banner: modern, non-intrusive, centered top */
        .alert-custom {
            position: fixed;
            top: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1050;
            min-width: 280px;
            max-width: 90vw;
            width: auto;
            background: #fff5f0;
            border-left: 5px solid #f97316;
            border-radius: 1rem;
            padding: 0.9rem 1.2rem;
            box-shadow: 0 12px 20px -10px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(2px);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #9b2c1d;
        }

        .alert-custom i {
            font-size: 1.4rem;
        }

        /* additional helper spacing */
        .mb-3-custom {
            margin-bottom: 1.5rem;
        }

        /* responsive touches */
        @media (max-width: 480px) {
            .card-body-custom {
                padding: 1.2rem 1.5rem 0.8rem 1.5rem;
            }
            .card-footer-custom {
                padding: 0rem 1.5rem 1.8rem 1.5rem;
            }
            .card-header-custom {
                padding: 1.5rem 1.5rem 0rem 1.5rem;
            }
            .form-input {
                padding: 0.75rem 1rem;
            }
        }

        /* optional hint text */
        .login-note {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 1rem;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">
        <!-- dynamic session error alert (appears fixed top, centered) -->
        @if (session('error'))
            <div class="alert-custom" role="alert" id="autoCloseAlert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
                <button type="button" style="background: transparent; border: none; margin-left: auto; color: #f97316;" onclick="this.parentElement.style.display='none'">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        <form action="" method="post">
            @csrf
            <!-- Logo header - clean -->
            <div class="card-header-custom">
                <img src="/image/logo_taka2.png" alt="Taka Logo" class="logo" onerror="this.src='https://placehold.co/300x80?text=Taka+Logo'">
            </div>

            <!-- Main form inputs -->
            <div class="card-body-custom">
                <!-- Username field -->
                <div class="mb-3-custom">
                    <input type="text" name="username" id="username" class="form-input" 
                           placeholder="Username" autocomplete="username" required>
                </div>

                <!-- Password field with toggle visibility -->
                <div class="password-group">
                    <input type="password" name="password" id="password" class="form-input" 
                           placeholder="Password" autocomplete="current-password" required>
                    <span class="toggle-password" onclick="togglePasswordVisibility()" role="button" aria-label="Toggle password visibility">
                        <i class="bi bi-eye" id="eye-open-icon"></i>
                        <i class="bi bi-eye-slash" id="eye-close-icon" style="display: none;"></i>
                    </span>
                </div>
                <!-- subtle optional hint: simple and clean -->
                <div class="login-note">
                    <i class="bi bi-shield-lock"></i> Secure access
                </div>
            </div>

            <!-- Footer & submit button -->
            <div class="card-footer-custom">
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Sign in
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Scripts: Bootstrap bundle, flatpickr (optional but kept) and toggle logic -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    // Enhanced toggle password with better icon sync
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open-icon');
        const eyeClose = document.getElementById('eye-close-icon');

        if (!passwordField || !eyeOpen || !eyeClose) return;

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClose.style.display = 'inline-block';
        } else {
            passwordField.type = 'password';
            eyeOpen.style.display = 'inline-block';
            eyeClose.style.display = 'none';
        }
    }

    // Automatic fading of error alert after 5 seconds (smoother UX)
    const alertBox = document.getElementById('autoCloseAlert');
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.transition = 'opacity 0.5s ease';
            alertBox.style.opacity = '0';
            setTimeout(() => {
                if (alertBox && alertBox.parentNode) alertBox.style.display = 'none';
            }, 500);
        }, 4500);
    }

    // Optional: if any click outside alert? not needed, but we add simple close
    // also adds slight interactivity: on enter key form submit works natively

    // additional minor enhancement: add dynamic placeholder effect? just clean
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement?.classList.add('focused');
        });
        input.addEventListener('blur', function() {
            this.parentElement?.classList.remove('focused');
        });
    });
</script>

<!-- Extra small inline style for better eye icon alignment (in case of any override) -->
<style>
    .toggle-password i {
        font-size: 1.25rem;
        vertical-align: middle;
    }
    .btn-login i {
        font-size: 1rem;
        vertical-align: middle;
    }
    .alert-custom button {
        cursor: pointer;
        background: transparent;
        padding: 0;
        font-size: 0.9rem;
        line-height: 1;
    }
    .alert-custom button i {
        font-size: 1rem;
    }
    .login-card form {
        display: flex;
        flex-direction: column;
    }
    /* remove default input background autofill styling */
    .form-input:-webkit-autofill,
    .form-input:-webkit-autofill:focus {
        transition: background-color 0s 600000s, color 0s 600000s;
    }
    .form-input[data-autocompleted] {
        background-color: transparent !important;
    }
</style>

<!-- Simple note: 
     The original flatpickr stylesheet is kept for consistency, but not used in this login form. 
     This ensures that if you extend date fields later, it remains compatible.
     Design improvements: 
     - cleaner card radius, modern gradient background
     - fixed floating alert with auto-dismiss and manual close
     - improved toggle password with proper icon swapping
     - subtle micro-interactions (hover, focus, transition)
     - responsive padding & margins
     - clean & simple but more polished visual hierarchy
-->
</body>
</html>