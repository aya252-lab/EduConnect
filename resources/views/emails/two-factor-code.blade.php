<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Poppins', Arial, sans-serif; background: #f4f4f8; margin: 0; padding: 40px 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header { background: #1a1a2e; padding: 30px; text-align: center; }
        .brand { font-size: 1.4rem; font-weight: 800; color: white; }
        .brand span { color: #7c3aed; }
        .body { padding: 36px 40px; }
        h2 { color: #1a1a2e; font-size: 1.2rem; margin-bottom: 12px; }
        p { color: #555; font-size: 0.9rem; line-height: 1.7; }
        .code-box {
            background: #f3f0ff;
            border: 2px dashed #7c3aed;
            border-radius: 12px;
            text-align: center;
            padding: 24px;
            margin: 24px 0;
        }
        .code {
            font-size: 2.4rem;
            font-weight: 800;
            color: #7c3aed;
            letter-spacing: 10px;
        }
        .expiry { color: #94a3b8; font-size: 0.8rem; margin-top: 8px; }
        .footer { background: #f8fafc; padding: 20px 40px; text-align: center; color: #94a3b8; font-size: 0.78rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="brand">EDU<span>CONNECT</span></div>
        </div>
        <div class="body">
            <h2>🔐 Votre code de vérification</h2>
            <p>Bonjour,<br>Voici votre code de connexion à deux facteurs pour accéder à votre espace administrateur EduConnect :</p>

            <div class="code-box">
                <div class="code">{{ $code }}</div>
                <div class="expiry">⏱ Ce code expire dans <strong>10 minutes</strong></div>
            </div>

            <p>Si vous n'avez pas demandé ce code, ignorez cet email. Votre compte est en sécurité.</p>
        </div>
        <div class="footer">
            © {{ date('Y') }} EduConnect. Tous droits réservés.<br>
            Rabat, Maroc — contact@educonnect.com
        </div>
    </div>
</body>
</html>
