<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConnect – Vérification 2FA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f0f1a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-2fa {
            background: #1a1a2e;
            border: 1px solid rgba(124,58,237,0.2);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }
        .brand {
            font-size: 1.4rem;
            font-weight: 800;
            color: white;
            text-align: center;
            margin-bottom: 8px;
        }
        .brand span { color: #7c3aed; }
        .icon-shield {
            width: 64px;
            height: 64px;
            background: rgba(124,58,237,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.6rem;
            color: #7c3aed;
        }
        h5 {
            color: white;
            font-weight: 700;
            text-align: center;
            margin-bottom: 6px;
        }
        .subtitle {
            color: rgba(255,255,255,0.5);
            font-size: 0.85rem;
            text-align: center;
            margin-bottom: 28px;
        }
        .otp-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 24px;
        }
        .otp-input {
            width: 50px;
            height: 56px;
            text-align: center;
            font-size: 1.4rem;
            font-weight: 700;
            background: rgba(255,255,255,0.05);
            border: 1.5px solid rgba(124,58,237,0.3);
            border-radius: 12px;
            color: white;
            outline: none;
            transition: 0.2s;
        }
        .otp-input:focus {
            border-color: #7c3aed;
            background: rgba(124,58,237,0.1);
            box-shadow: 0 0 0 3px rgba(124,58,237,0.15);
        }
        .btn-verify {
            width: 100%;
            background: #7c3aed;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: 0.2s;
            cursor: pointer;
        }
        .btn-verify:hover {
            background: #6d28d9;
            transform: translateY(-1px);
        }
        .resend-link {
            color: #7c3aed;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .resend-link:hover { color: #6d28d9; text-decoration: underline; }
        .alert-info-custom {
            background: rgba(124,58,237,0.1);
            border: 1px solid rgba(124,58,237,0.2);
            color: rgba(255,255,255,0.8);
            border-radius: 10px;
            font-size: 0.85rem;
            padding: 12px 16px;
            margin-bottom: 20px;
        }
        .error-msg {
            color: #f87171;
            font-size: 0.82rem;
            text-align: center;
            margin-bottom: 12px;
        }
        .timer {
            color: rgba(255,255,255,0.4);
            font-size: 0.8rem;
            text-align: center;
            margin-top: 16px;
        }
    </style>
</head>
<body>

<div class="card-2fa">
    <div class="brand">EDU<span>CONNECT</span></div>

    <div class="icon-shield">
        <i class="fas fa-shield-alt"></i>
    </div>

    <h5>Vérification en 2 étapes</h5>
    <p class="subtitle">Un code à 6 chiffres a été envoyé à<br><strong style="color:rgba(255,255,255,0.7);">{{ Auth::user()->email }}</strong></p>

    {{-- INFO --}}
    @if(session('info'))
        <div class="alert-info-custom">
            <i class="fas fa-envelope me-2" style="color:#7c3aed;"></i>{{ session('info') }}
        </div>
    @endif

    {{-- ERRORS --}}
    @if($errors->any())
        <div class="error-msg">
            <i class="fas fa-exclamation-circle me-1"></i>{{ $errors->first() }}
        </div>
    @endif

    {{-- FORM --}}
    <form action="{{ route('2fa.verify') }}" method="POST" id="otpForm">
        @csrf
        <input type="hidden" name="code" id="hiddenCode">

        <div class="otp-inputs">
            @for($i = 1; $i <= 6; $i++)
                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]">
            @endfor
        </div>

        <button type="submit" class="btn-verify">
            <i class="fas fa-check-circle me-2"></i>Vérifier le code
        </button>
    </form>

    <div class="text-center mt-3">
        <span style="color:rgba(255,255,255,0.4);font-size:0.83rem;">Vous n'avez pas reçu le code ?</span>
        <a href="{{ route('2fa.resend') }}" class="resend-link ms-1">Renvoyer</a>
    </div>

    <div class="timer" id="timer">Code valide pendant <span id="countdown">10:00</span></div>
</div>

<script>
    // OTP auto-focus
    const inputs = document.querySelectorAll('.otp-input');
    inputs.forEach((input, i) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9]/g, '');
            if (input.value && i < inputs.length - 1) inputs[i + 1].focus();
            updateHidden();
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && i > 0) inputs[i - 1].focus();
        });
    });

    function updateHidden() {
        document.getElementById('hiddenCode').value = [...inputs].map(i => i.value).join('');
    }

    // Countdown 10 minutes
    let seconds = 600;
    const countdown = document.getElementById('countdown');
    const interval = setInterval(() => {
        seconds--;
        if (seconds <= 0) { clearInterval(interval); countdown.textContent = 'Expiré'; return; }
        const m = Math.floor(seconds / 60).toString().padStart(2, '0');
        const s = (seconds % 60).toString().padStart(2, '0');
        countdown.textContent = m + ':' + s;
    }, 1000);
</script>

</body>
</html>
