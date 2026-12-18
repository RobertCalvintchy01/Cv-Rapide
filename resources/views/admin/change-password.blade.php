<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Changer le mot de passe — Administration</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background: #111827;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .container {
        width: 100%;
        max-width: 500px;
    }

    .card {
        background: white;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
    }

    .header {
        text-align: center;
        margin-bottom: 30px;
    }

    .icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #d6a85f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
    }

    h1 {
        color: #111827;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .subtitle {
        color: #6b7280;
        font-size: 14px;
    }

    .success {
        background: #dcfce7;
        color: #166534;
        padding: 13px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .errors {
        background: #fee2e2;
        color: #991b1b;
        padding: 13px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .errors ul {
        margin: 0;
        padding-left: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #111827;
        font-weight: 600;
        font-size: 14px;
    }

    input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 15px;
        outline: none;
        transition: 0.3s;
    }

    input:focus {
        border-color: #d6a85f;
        box-shadow: 0 0 0 3px rgba(214, 168, 95, 0.15);
    }

    .password-help {
        color: #6b7280;
        font-size: 12px;
        margin-top: 6px;
    }

    .button {
        width: 100%;
        border: none;
        padding: 14px;
        border-radius: 8px;
        background: #d6a85f;
        color: #111827;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .button:hover {
        background: #c5964d;
        transform: translateY(-1px);
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 25px;
        color: #6b7280;
        text-decoration: none;
        font-size: 14px;
    }

    .back-link:hover {
        color: #d6a85f;
    }

    @media (max-width: 500px) {
        .card {
            padding: 30px 22px;
        }

        h1 {
            font-size: 23px;
        }
    }
</style>


</head>

<body>


<div class="container">

    <div class="card">

        <div class="header">

            <div class="icon">
                🔑
            </div>

            <h1>Changer mon mot de passe</h1>

            <p class="subtitle">
                Modifiez le mot de passe de votre compte administrateur.
            </p>

        </div>


        @if(session('success'))

            <div class="success">
                {{ session('success') }}
            </div>

        @endif


        @if($errors->any())

            <div class="errors">

                <ul>

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            action="{{ route('admin.change-password.update') }}"
            method="POST"
        >

            @csrf


            <div class="form-group">

                <label for="current_password">
                    Mot de passe actuel
                </label>

                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    placeholder="Votre mot de passe actuel"
                    required
                    autofocus
                >

            </div>


            <div class="form-group">

                <label for="password">
                    Nouveau mot de passe
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Votre nouveau mot de passe"
                    required
                >

                <div class="password-help">
                    Minimum 8 caractères.
                </div>

            </div>


            <div class="form-group">

                <label for="password_confirmation">
                    Confirmer le nouveau mot de passe
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Confirmez votre nouveau mot de passe"
                    required
                >

            </div>


            <button type="submit" class="button">
                Modifier le mot de passe
            </button>

        </form>


        <a
            href="{{ route('messages.index') }}"
            class="back-link"
        >
            ← Retour aux messages
        </a>

    </div>

</div>


</body>

</html>
