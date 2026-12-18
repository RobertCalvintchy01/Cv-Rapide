<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Mon compte — Mon CV</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background: #f5f7fa;
        color: #1f2937;
        min-height: 100vh;
    }

    .header {
        background: #111827;
        color: white;
        padding: 20px 40px;
    }

    .header-container {
        max-width: 1100px;
        margin: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 24px;
        font-weight: bold;
        color: #d6a85f;
    }

    .back-link {
        color: white;
        text-decoration: none;
        font-size: 15px;
    }

    .back-link:hover {
        color: #d6a85f;
    }

    .container {
        max-width: 900px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    h1 {
        color: #111827;
        margin-bottom: 10px;
    }

    .subtitle {
        color: #6b7280;
        margin-bottom: 35px;
    }

    .user-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 35px;
    }

    .info-box {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
    }

    .info-label {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 8px;
    }

    .info-value {
        font-size: 17px;
        font-weight: bold;
        color: #111827;
    }

    .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .button {
        display: inline-block;
        padding: 13px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        border: none;
        cursor: pointer;
        font-size: 15px;
    }

    .button-primary {
        background: #d6a85f;
        color: #111827;
    }

    .button-primary:hover {
        background: #c2964e;
    }

    .button-secondary {
        background: #111827;
        color: white;
    }

    .button-secondary:hover {
        background: #1f2937;
    }

    .button-edit {
        background: #374151;
        color: white;
    }

    .button-edit:hover {
        background: #4b5563;
    }

    .button-formation {
        background: #6b7280;
        color: white;
    }

    .button-formation:hover {
        background: #4b5563;
    }

    .button-langue {
        background: #d6a85f;
        color: #111827;
    }

    .button-langue:hover {
        background: #c2964e;
    }

    .logout-form {
        display: inline;
    }

    .logout-button {
        background: #dc2626;
        color: white;
    }

    .logout-button:hover {
        background: #b91c1c;
    }

    @media (max-width: 700px) {

        .header {
            padding: 18px 20px;
        }

        .header-container {
            flex-direction: column;
            gap: 12px;
        }

        .container {
            margin: 30px auto;
        }

        .card {
            padding: 25px 20px;
        }

        .user-info {
            grid-template-columns: 1fr;
        }

        .actions {
            flex-direction: column;
        }

        .button {
            width: 100%;
            text-align: center;
        }
    }
</style>


</head>

<body>

<header class="header">
    <div class="header-container">


    <div class="logo">
         CV-Rapide
    </div>

    <a href="{{ url('/') }}" class="back-link">
        ← Retour à l'accueil
    </a>

</div>


</header>

<main class="container">


<div class="card">

    <h1>Mon compte</h1>

    <p class="subtitle">
        Bienvenue {{ Auth::user()->name }} 👋
    </p>

    <div class="user-info">

        <div class="info-box">
            <div class="info-label">
                Nom
            </div>

            <div class="info-value">
                {{ Auth::user()->name }}
            </div>
        </div>

        <div class="info-box">
            <div class="info-label">
                Adresse e-mail
            </div>

            <div class="info-value">
                {{ Auth::user()->email }}
            </div>
        </div>

    </div>

    <div class="actions">

        <a href="{{ url('/') }}" class="button button-primary">
            Voir mon CV
        </a>

        <a href="{{ route('cv.edit') }}" class="button button-edit">
            Modifier mon CV
        </a>

        <a href="{{ route('experiences.index') }}" class="button button-edit">
            💼 Mes expériences
        </a>

        <a href="{{ route('formations.index') }}" class="button button-formation">
            🎓 Mes formations
        </a>

        <a href="{{ route('langues.index') }}" class="button button-langue">
            🌍 Mes langues
        </a>

        <a href="{{ route('interets.index') }}" class="button button-langue">
    ❤️ Mes intérêts
        </a>

        



        <a href="{{ route('cv.pdf') }}" class="button button-secondary">
            Télécharger mon CV en PDF
        </a>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf

            <button type="submit" class="button logout-button">
                Déconnexion
            </button>
        </form>

    </div>

</div>

</main>

</body>
</html>
