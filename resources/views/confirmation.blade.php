<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Confirmation</title>
</head>

<body style="background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh;">
    <div
        style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); max-width: 500px; width: 100%;">
        <h2 style="color: #3b82f6; margin-bottom: 20px;">Message envoyé !</h2>
        <p><strong>Nom :</strong> {{ $nom }}</p>
        <p><strong>Email :</strong> {{ $email }}</p>
        <p><strong>Message :</strong> {!! nl2br(e($message)) !!}</p>
        <br>
        <a href="{{ route('portfolio.index') }}" class="btn primary" style="display:block; text-align:center;">Retour</a>
    </div>
</body>

</html>
