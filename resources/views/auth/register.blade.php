<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Créer mon compte — CV</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: Arial, Helvetica, sans-serif;
        background: #f5f1eb;
        padding: 20px;
    }

    .container {
        width: 100%;
        max-width: 480px;
        background: white;
        padding: 40px;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .logo {
        text-align: center;
        margin-bottom: 25px;
    }

    .logo h1 {
        color: #5a3825;
        font-size: 30px;
        letter-spacing: 2px;
    }

    .logo p {
        color: #777;
        margin-top: 8px;
        font-size: 15px;
    }

    h2 {
        text-align: center;
        color: #3e2f24;
        margin-bottom: 30px;
        font-size: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #3e2f24;
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #d8d0c8;
        border-radius: 9px;
        font-size: 15px;
        outline: none;
        transition: 0.2s;
    }

    input:focus {
        border-color: #5a3825;
        box-shadow: 0 0 0 3px rgba(90, 56, 37, 0.08);
    }

    .error {
        margin-top: 7px;
        color: #b42318;
        font-size: 14px;
    }

    .button {
        width: 100%;
        border: none;
        padding: 14px;
        border-radius: 9px;
        background: #5a3825;
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
    }

    .button:hover {
        background: #3e2f24;
    }

    .login-link {
        text-align: center;
        margin-top: 25px;
        color: #666;
        font-size: 15px;
    }

    .login-link a {
        color: #5a3825;
        font-weight: bold;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    .back {
        text-align: center;
        margin-top: 20px;
    }

    .back a {
        color: #777;
        text-decoration: none;
        font-size: 14px;
    }

    .back a:hover {
        color: #5a3825;
    }

    @media (max-width: 500px) {
        .container {
            padding: 30px 22px;
        }

        .logo h1 {
            font-size: 25px;
        }
    }
</style>


</head>

<body>

<div class="container">


<div class="logo">
    <h1>MON CV</h1>
    <p>Créez votre CV professionnel</p>
</div>

<h2>Créer mon compte</h2>

@if ($errors->any())
    <div style="
        background: #fff1f0;
        border: 1px solid #f0b8b2;
        color: #b42318;
        padding: 12px 15px;
        border-radius: 9px;
        margin-bottom: 20px;
    ">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('register.submit') }}">
    @csrf

    <div class="form-group">
        <label for="name">Nom complet</label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Votre nom complet"
            required
            autofocus
        >
    </div>

    <div class="form-group">
        <label for="email">Adresse e-mail</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="exemple@email.com"
            required
        >
    </div>

    <div class="form-group">
        <label for="password">Mot de passe</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Minimum 8 caractères"
            required
        >
    </div>

    <div class="form-group">
        <label for="password_confirmation">Confirmer le mot de passe</label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            placeholder="Retapez votre mot de passe"
            required
        >
    </div>

    <button type="submit" class="button">
        Créer mon compte
    </button>
</form>

<div class="login-link">
    Vous avez déjà un compte ?
    <a href="{{ route('login') }}">Se connecter</a>
</div>

<div class="back">
    <a href="{{ url('/') }}">← Retour à l'accueil</a>
</div>


</div>

</body>
</html>
