<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @auth
            {{ Auth::user()->name }} — Mon CV
        @else
            Mon CV — Portfolio professionnel
        @endauth
    </title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #1f2937;
        }

        nav {
            background: #111827;
            padding: 20px 40px;
        }

        .nav-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .logo {
            color: white;
            font-size: 22px;
            font-weight: bold;
            white-space: nowrap;
        }

        .menu {
            display: flex;
            gap: 25px;
            list-style: none;
            align-items: center;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .menu a {
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        .menu a:hover {
            color: #d6a85f;
        }

        .menu button:hover {
            color: #d6a85f !important;
        }

        .hero {
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #111827, #263449);
            color: white;
        }

        .hero-content {
            max-width: 800px;
        }

        .photo {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            border: 5px solid #d6a85f;
            margin-bottom: 25px;
            margin-left: auto;
            margin-right: auto;
            overflow: hidden;
            background: #374151;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .hero h2 {
            color: #d6a85f;
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: normal;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            color: #e5e7eb;
        }

        .buttons {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .btn-primary {
            background: #d6a85f;
            color: #111827;
        }

        .btn-secondary {
            border: 1px solid white;
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .langues-section {
            background: #f5f6f8;
            padding: 80px 40px;
        }

        .section-container {
            max-width: 1200px;
            margin: auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title span {
            color: #d6a85f;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .section-title h2 {
            margin-top: 8px;
            font-size: 36px;
            color: #111827;
        }

        .langues-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .langue-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }

        .langue-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .langue-header h3 {
            font-size: 20px;
            color: #111827;
        }

        .langue-header span {
            color: #d6a85f;
            font-size: 13px;
            font-weight: bold;
        }

        .progress {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .progress-bar {
            height: 100%;
            background: #d6a85f;
            border-radius: 20px;
        }

        .langue-card p {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
        }

        @media (max-width: 1000px) {
            nav {
                padding: 18px 20px;
            }

            .nav-container {
                flex-direction: column;
            }

            .menu {
                justify-content: center;
            }
        }

        @media (max-width: 900px) {
            .langues-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            #profil > div > div:last-child {
                grid-template-columns: 1fr !important;
            }

            #profil {
                padding: 60px 20px !important;
            }

            #profil h2 {
                font-size: 30px !important;
            }
        }

        @media (max-width: 800px) {
            .menu {
                gap: 15px;
            }

            .hero {
                min-height: 550px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero h2 {
                font-size: 20px;
            }

            .hero p {
                font-size: 16px;
            }
        }

        @media (max-width: 600px) {
            .langues-section {
                padding: 60px 20px;
            }

            .section-title h2 {
                font-size: 30px;
            }

            .langues-grid {
                grid-template-columns: 1fr;
            }

            .langue-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 500px) {
            .photo {
                width: 120px;
                height: 120px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .menu {
                gap: 10px;
            }

            .menu a,
            .menu button {
                font-size: 13px !important;
            }
        }

        .contact-section {
            background: #111827;
            padding: 80px 20px;
            color: white;
        }

        .contact-container {
            max-width: 1100px;
            margin: auto;
        }

        .contact-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .contact-title span {
            color: #d6a85f;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .contact-title h2 {
            font-size: 36px;
            margin-top: 8px;
            margin-bottom: 15px;
        }

        .contact-title p {
            color: #d1d5db;
            font-size: 16px;
            line-height: 1.7;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 40px;
            align-items: stretch;
        }

        .contact-info {
            background: #1f2937;
            padding: 35px;
            border-radius: 15px;
            border-left: 4px solid #d6a85f;
        }

        .contact-info h3 {
            font-size: 25px;
            margin-bottom: 15px;
        }

        .contact-info > p {
            color: #d1d5db;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .contact-icon {
            width: 45px;
            height: 45px;
            background: #d6a85f;
            color: #111827;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .contact-item strong {
            display: block;
            margin-bottom: 5px;
        }

        .contact-item span {
            color: #d1d5db;
            font-size: 14px;
            word-break: break-word;
        }

        .contact-form {
            background: white;
            padding: 35px;
            border-radius: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #111827;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #d6a85f;
        }

        .form-group textarea {
            resize: vertical;
        }

        .contact-button {
            width: 100%;
            padding: 14px;
            background: #d6a85f;
            color: #111827;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
        }

        .contact-button:hover {
            opacity: 0.85;
        }

        @media (max-width: 800px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            .contact-section {
                padding: 60px 20px;
            }

            .contact-title h2 {
                font-size: 30px;
            }

            .contact-info,
            .contact-form {
                padding: 25px;
            }
        }

        .footer {
            background: #0b1120;
            color: white;
            padding: 45px 20px 25px;
            text-align: center;
        }

        .footer-container {
            max-width: 1100px;
            margin: auto;
        }

        .footer-logo {
            font-size: 22px;
            font-weight: bold;
            color: #d6a85f;
            margin-bottom: 10px;
        }

        .footer p {
            color: #cbd5e1;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .footer-links a {
            color: #e5e7eb;
            text-decoration: none;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: #d6a85f;
        }

        .footer-bottom {
            border-top: 1px solid #374151;
            padding-top: 20px;
            color: #9ca3af;
            font-size: 13px;
        }

        .welcome-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(214, 168, 95, 0.35);
            padding: 35px;
            border-radius: 18px;
        }

        .welcome-box h1 {
            color: white;
            margin-bottom: 15px;
        }

        .welcome-box p {
            color: #d1d5db;
            line-height: 1.8;
        }

        @media (max-width: 500px) {
            .footer {
                padding: 40px 20px 20px;
            }

            .footer-links {
                gap: 12px 18px;
            }
        }

      
/* =========================
   INTÉRÊTS
========================= */

.interets-section {
    padding: 70px 20px;
    background: #f5f6f8;
}

.interets-grid {
    max-width: 1000px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.interet-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 22px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.interet-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.09);
}

.interet-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #111827;
    color: #d6a85f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}

.interet-name {
    color: #111827;
    font-size: 15px;
    font-weight: 600;
}

@media (max-width: 700px) {

    .interets-section {
        padding: 55px 15px;
    }

    .interets-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .interet-card {
        padding: 18px;
    }
}


    </style>
</head>

<body>

<nav>
    <div class="nav-container">

        <div class="logo">
             CV-Rapide
        </div>

        <ul class="menu">

            <li><a href="#accueil">Accueil</a></li>
            <li><a href="#profil">Profil</a></li>
            <li><a href="#experience">Expérience</a></li>
            <li><a href="#formation">Formation</a></li>
            <li><a href="#langues">Langues</a></li>
            <li><a href="#contact">Contact</a></li>

            @auth

                <li>
                    <a href="{{ route('account') }}">
                        👤 {{ Auth::user()->name }}
                    </a>
                </li>

                <li>
                    <a href="{{ route('account') }}">
                        Mon compte
                    </a>
                </li>

                <li>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf

                        <button type="submit" style="
                            background: none;
                            border: none;
                            color: white;
                            font-size: 15px;
                            cursor: pointer;
                            padding: 0;
                            font-family: inherit;
                        ">
                            Déconnexion
                        </button>
                    </form>
                </li>

            @else

                <li>
                    <a href="{{ route('login') }}">
                        Connexion
                    </a>
                </li>

                <li>
                    <a href="{{ route('register') }}">
                        Créer un compte
                    </a>
                </li>

            @endauth

        </ul>
    </div>
</nav>


{{-- ========================================================= --}}
{{-- HERO --}}
{{-- ========================================================= --}}

<section class="hero" id="accueil">

    <div class="hero-content">

        @auth

            <div class="photo">
                <img
                    src="{{ $cv && $cv->photo ? asset('storage/' . $cv->photo) : asset('images/profile.jpg') }}"
                    alt="Photo de profil de {{ Auth::user()->name }}"
                >
            </div>

            <h1>
                {{ Auth::user()->name }}
            </h1>

            <h2>
                {{ $cv->profession ?: 'Profession à renseigner' }}
            </h2>

            <p>
                {{ $cv->description ?: 'Présentez votre parcours professionnel et vos objectifs.' }}
            </p>

            <div class="buttons">

                <a href="#profil" class="btn btn-primary">
                    Découvrir mon profil
                </a>

                <a href="#contact" class="btn btn-secondary">
                    Me contacter
                </a>

                <a href="{{ route('cv.pdf') }}" class="btn btn-primary">
                    Télécharger mon CV en PDF
                </a>

            </div>

        @else

            <div class="welcome-box">

                <h1>
                    Créez votre CV professionnel
                </h1>

                <p>
                    Créez gratuitement votre compte et personnalisez
                    votre CV avec vos informations, votre photo,
                    votre profession et votre présentation.
                </p>

                <div class="buttons">

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Créer mon compte
                    </a>

                    <a href="{{ route('login') }}" class="btn btn-secondary">
                        Se connecter
                    </a>

                </div>

            </div>

        @endauth

    </div>

</section>


{{-- ========================================================= --}}
{{-- PROFIL --}}
{{-- ========================================================= --}}

<section id="profil" style="
    background: #ffffff;
    padding: 80px 20px;
">

    <div style="
        max-width: 1000px;
        margin: auto;
    ">

        <div style="text-align: center; margin-bottom: 45px;">

            <h2 style="
                font-size: 36px;
                color: #111827;
                margin-bottom: 15px;
            ">
                À propos de moi
            </h2>

            <div style="
                width: 60px;
                height: 4px;
                background: #d6a85f;
                margin: auto;
                border-radius: 5px;
            "></div>

        </div>

        @auth

            <div style="
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 40px;
                align-items: center;
            ">

                <div>

                    <h3 style="
                        font-size: 26px;
                        color: #111827;
                        margin-bottom: 20px;
                    ">
                        {{ Auth::user()->name }}
                    </h3>

                    <p style="
                        color: #4b5563;
                        line-height: 1.8;
                        font-size: 17px;
                    ">
                        {{ $cv->description ?: 'Ajoutez votre présentation depuis la rubrique « Modifier mon CV ».' }}
                    </p>

                </div>

                <div style="
                    background: #f5f6f8;
                    padding: 30px;
                    border-radius: 15px;
                    border-left: 4px solid #d6a85f;
                ">

                    <p style="margin-bottom: 18px;">
                        <strong>📍 Ville :</strong><br>
                        {{ $cv->ville ?: 'Non renseignée' }}
                    </p>

                    <p style="margin-bottom: 18px;">
                        <strong>💼 Profession :</strong><br>
                        {{ $cv->profession ?: 'Non renseignée' }}
                    </p>

                    <p style="margin-bottom: 18px;">
                        <strong>📧 Email :</strong><br>
                        {{ Auth::user()->email }}
                    </p>

                    <p>
                        <strong>📱 Téléphone :</strong><br>
                        {{ $cv->telephone ?: 'Non renseigné' }}
                    </p>

                </div>

            </div>

        @else

            <div style="
                max-width: 750px;
                margin: auto;
                text-align: center;
                background: #f5f6f8;
                padding: 40px;
                border-radius: 15px;
                border-left: 4px solid #d6a85f;
            ">

                <h3 style="
                    color: #111827;
                    font-size: 25px;
                    margin-bottom: 15px;
                ">
                    Votre profil professionnel
                </h3>

                <p style="
                    color: #4b5563;
                    line-height: 1.8;
                    font-size: 17px;
                    margin-bottom: 25px;
                ">
                    Après votre inscription, vous pourrez ajouter
                    votre nom, votre profession, votre présentation,
                    votre ville, votre téléphone et votre photo.
                </p>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Créer mon CV
                </a>

            </div>

        @endauth

    </div>

</section>


{{-- ========================================================= --}}
{{-- EXPERIENCE --}}
{{-- ========================================================= --}}

<section id="experience" style="
    background: #f5f6f8;
    padding: 80px 20px;
">

    <div style="
        max-width: 1000px;
        margin: auto;
    ">

        <div style="
            text-align: center;
            margin-bottom: 50px;
        ">

            <h2 style="
                font-size: 36px;
                color: #111827;
                margin-bottom: 15px;
            ">
                Expériences professionnelles
            </h2>

            <div style="
                width: 60px;
                height: 4px;
                background: #d6a85f;
                margin: auto;
                border-radius: 5px;
            "></div>

        </div>

        @auth

            @forelse($experiences as $experience)

                <div style="
                    background: white;
                    padding: 30px;
                    border-radius: 15px;
                    margin-bottom: 25px;
                    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
                    border-left: 5px solid #d6a85f;
                ">

                    <div style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        gap: 20px;
                        flex-wrap: wrap;
                    ">

                        <div>

                            <h3 style="
                                color: #111827;
                                font-size: 23px;
                                margin-bottom: 8px;
                            ">
                                {{ $experience->poste }}
                            </h3>

                            @if($experience->entreprise || $experience->lieu)

                                <p style="
                                    color: #d6a85f;
                                    font-weight: bold;
                                ">

                                    @if($experience->entreprise)
                                        {{ $experience->entreprise }}
                                    @endif

                                    @if($experience->entreprise && $experience->lieu)
                                        —
                                    @endif

                                    @if($experience->lieu)
                                        {{ $experience->lieu }}
                                    @endif

                                </p>

                            @endif

                        </div>

                        <span style="
                            background: #111827;
                            color: white;
                            padding: 8px 15px;
                            border-radius: 20px;
                            font-size: 14px;
                        ">

                            @if($experience->date_debut)
                                {{ $experience->date_debut->format('m/Y') }}
                            @else
                                Date non renseignée
                            @endif

                            —

                            @if($experience->en_cours)
                                Aujourd'hui
                            @elseif($experience->date_fin)
                                {{ $experience->date_fin->format('m/Y') }}
                            @else
                                Date non renseignée
                            @endif

                        </span>

                    </div>

                    @if($experience->description)

                        <p style="
                            color: #4b5563;
                            line-height: 1.8;
                            margin-top: 20px;
                        ">
                            {{ $experience->description }}
                        </p>

                    @endif

                </div>

            @empty

                <div style="
                    background: white;
                    padding: 40px;
                    border-radius: 15px;
                    text-align: center;
                    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
                    border-left: 5px solid #d6a85f;
                ">

                    <h3 style="
                        color: #111827;
                        font-size: 23px;
                        margin-bottom: 15px;
                    ">
                        Aucune expérience professionnelle
                    </h3>

                    <p style="
                        color: #6b7280;
                        line-height: 1.7;
                        margin-bottom: 25px;
                    ">
                        Ajoutez vos expériences professionnelles
                        depuis votre espace personnel.
                    </p>

                    <a href="{{ route('experiences.create') }}" class="btn btn-primary">
                        Ajouter une expérience
                    </a>

                </div>

            @endforelse

        @else

            <div style="
                background: white;
                padding: 40px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 5px 20px rgba(0,0,0,0.06);
                border-left: 5px solid #d6a85f;
            ">

                <h3 style="
                    color: #111827;
                    font-size: 23px;
                    margin-bottom: 15px;
                ">
                    Votre parcours professionnel
                </h3>

                <p style="
                    color: #6b7280;
                    line-height: 1.7;
                    margin-bottom: 25px;
                ">
                    Connectez-vous ou créez votre compte pour
                    ajouter vos expériences professionnelles.
                </p>

                <div class="buttons">

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Créer mon CV
                    </a>

                    <a href="{{ route('login') }}" class="btn btn-secondary"
                       style="background: #111827;">
                        Se connecter
                    </a>

                </div>

            </div>

        @endauth

    </div>

</section>


{{-- ========================================================= --}}
{{-- FORMATION --}}
{{-- ========================================================= --}}

<section id="formation" style="
    background: #ffffff;
    padding: 80px 20px;
">

    <div style="
        max-width: 1000px;
        margin: auto;
    ">

        <div style="
            text-align: center;
            margin-bottom: 50px;
        ">

            <h2 style="
                font-size: 36px;
                color: #111827;
                margin-bottom: 15px;
            ">
                Formation
            </h2>

            <div style="
                width: 60px;
                height: 4px;
                background: #d6a85f;
                margin: auto;
                border-radius: 5px;
            "></div>

        </div>

        @auth

            @forelse($formations as $formation)

                <div style="
                    display: grid;
                    grid-template-columns: 140px 1fr;
                    gap: 30px;
                    margin-bottom: 35px;
                    align-items: start;
                ">

                    <div style="
                        background: #111827;
                        color: white;
                        padding: 15px;
                        border-radius: 10px;
                        text-align: center;
                        font-weight: bold;
                    ">

                        @if($formation->date_debut)
                            {{ $formation->date_debut->format('Y') }}
                        @else
                            Année
                        @endif

                    </div>

                    <div style="
                        border-left: 3px solid #d6a85f;
                        padding-left: 25px;
                    ">

                        <h3 style="
                            color: #111827;
                            font-size: 22px;
                            margin-bottom: 8px;
                        ">
                            {{ $formation->diplome }}
                        </h3>

                        @if($formation->etablissement || $formation->lieu)

                            <p style="
                                color: #d6a85f;
                                font-weight: bold;
                                margin-bottom: 12px;
                            ">

                                @if($formation->etablissement)
                                    {{ $formation->etablissement }}
                                @endif

                                @if($formation->etablissement && $formation->lieu)
                                    —
                                @endif

                                @if($formation->lieu)
                                    {{ $formation->lieu }}
                                @endif

                            </p>

                        @endif

                        @if($formation->date_debut || $formation->date_fin)

                            <p style="
                                color: #6b7280;
                                font-size: 14px;
                                margin-bottom: 12px;
                            ">

                                @if($formation->date_debut)
                                    {{ $formation->date_debut->format('m/Y') }}
                                @endif

                                —

                                @if($formation->en_cours)
                                    Aujourd'hui
                                @elseif($formation->date_fin)
                                    {{ $formation->date_fin->format('m/Y') }}
                                @endif

                            </p>

                        @endif

                        @if($formation->description)

                            <p style="
                                color: #4b5563;
                                line-height: 1.7;
                            ">
                                {{ $formation->description }}
                            </p>

                        @endif

                    </div>

                </div>

            @empty

                <div style="
                    background: #f5f6f8;
                    padding: 40px;
                    border-radius: 15px;
                    text-align: center;
                    border-left: 5px solid #d6a85f;
                ">

                    <h3 style="
                        color: #111827;
                        font-size: 23px;
                        margin-bottom: 15px;
                    ">
                        Aucune formation
                    </h3>

                    <p style="
                        color: #6b7280;
                        line-height: 1.7;
                    ">
                        Ajoutez vos formations depuis votre espace personnel.
                    </p>

                </div>

            @endforelse

        @else

            <div style="
                background: #f5f6f8;
                padding: 40px;
                border-radius: 15px;
                text-align: center;
                border-left: 5px solid #d6a85f;
            ">

                <h3 style="
                    color: #111827;
                    font-size: 23px;
                    margin-bottom: 15px;
                ">
                    Votre parcours académique
                </h3>

                <p style="
                    color: #6b7280;
                    line-height: 1.7;
                    margin-bottom: 25px;
                ">
                    Créez votre compte pour ajouter vos formations
                    et présenter votre parcours académique.
                </p>

                <div class="buttons">

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Créer mon CV
                    </a>

                    <a href="{{ route('login') }}"
                       class="btn btn-secondary"
                       style="background: #111827;">
                        Se connecter
                    </a>

                </div>

            </div>

        @endauth

    </div>

</section>


{{-- ========================================================= --}}
{{-- LANGUES --}}
{{-- ========================================================= --}}

<section id="langues" class="langues-section">

    <div class="section-container">

        <h2 class="section-title">Langues</h2>

        <div class="langues-grid">

            @auth

                @forelse($langues as $langue)

                    @php
                        $progress = match($langue->niveau) {
                            'Débutant' => 25,
                            'Intermédiaire' => 50,
                            'Avancé' => 75,
                            'Courant' => 90,
                            'Bilingue' => 100,
                            'Langue maternelle' => 100,
                            default => 50,
                        };

                        $description = match($langue->niveau) {
                            'Débutant' => 'Notions de base dans cette langue.',
                            'Intermédiaire' => 'Bonne compréhension et communication.',
                            'Avancé' => 'Très bonne maîtrise de cette langue.',
                            'Courant' => 'Bonne maîtrise à l’écrit comme à l’oral.',
                            'Bilingue' => 'Maîtrise avancée à l’écrit comme à l’oral.',
                            'Langue maternelle' => 'Maîtrise naturelle à l’écrit comme à l’oral.',
                            default => 'Niveau de langue renseigné.',
                        };
                    @endphp

                    <div class="langue-card">

                        <div class="langue-header">
                            <h3>{{ $langue->nom }}</h3>
                            <span>{{ $langue->niveau }}</span>
                        </div>

                        <div class="progress">
                            <div
                                class="progress-bar"
                                style="width: {{ $progress }}%;"
                            ></div>
                        </div>

                        <p>{{ $description }}</p>

                    </div>

                @empty

                    <div style="
                        grid-column: 1 / -1;
                        text-align: center;
                        padding: 30px;
                        background: white;
                        border-radius: 14px;
                    ">
                        <p style="margin: 0; color: #666;">
                            Aucune langue n’a encore été ajoutée à ce CV.
                        </p>
                    </div>

                @endforelse

            @else

                <div style="
                    grid-column: 1 / -1;
                    text-align: center;
                    padding: 30px;
                    background: white;
                    border-radius: 14px;
                ">
                    <p style="margin: 0; color: #666;">
                        Créez votre CV pour ajouter vos langues.
                    </p>
                </div>

            @endauth

        </div>

    </div>

</section>

<section id="interets" class="interets-section">
    <div class="section-container">

        <h2 class="section-title">Intérêts</h2>

        <div class="interets-grid">

            @auth

                @forelse($interets as $interet)

                    <div class="interet-card">
                        <span class="interet-icon">♥</span>
                        <span class="interet-name">
                            {{ $interet->nom }}
                        </span>
                    </div>

                @empty

                    <div style="grid-column: 1 / -1; text-align: center; padding: 30px; background: white; border-radius: 14px;">
                        <p style="margin: 0; color: #666;">
                            Aucun intérêt n’a encore été ajouté à ce CV.
                        </p>
                    </div>

                @endforelse

            @else

                <div style="grid-column: 1 / -1; text-align: center; padding: 30px; background: white; border-radius: 14px;">
                    <p style="margin: 0; color: #666;">
                        Créez votre CV pour ajouter vos intérêts.
                    </p>
                </div>

            @endauth

        </div>

    </div>
</section>




{{-- ========================================================= --}}
{{-- CONTACT --}}
{{-- ========================================================= --}}

<section id="contact" class="contact-section">

    <div class="contact-container">

        <div class="contact-title">

            <span>RESTONS EN CONTACT</span>

            <h2>Me contacter</h2>

            <p>
                Vous avez un projet ou une opportunité ?
                N'hésitez pas à me contacter.
            </p>

        </div>

        <div class="contact-grid">

            <div class="contact-info">

                @auth

                    <h3>
                        Parlons de votre projet
                    </h3>

                    <p>
                        Vous pouvez contacter
                        <strong>{{ Auth::user()->name }}</strong>
                        pour échanger autour de projets,
                        d'opportunités professionnelles
                        ou de collaborations.
                    </p>

                    <div class="contact-item">

                        <div class="contact-icon">
                            📧
                        </div>

                        <div>
                            <strong>Email</strong>
                            <span>{{ Auth::user()->email }}</span>
                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">
                            📱
                        </div>

                        <div>
                            <strong>Téléphone</strong>
                            <span>{{ $cv->telephone ?: 'Non renseigné' }}</span>
                        </div>

                    </div>

                    <div class="contact-item">

                        <div class="contact-icon">
                            📍
                        </div>

                        <div>
                            <strong>Localisation</strong>
                            <span>{{ $cv->ville ?: 'Non renseignée' }}</span>
                        </div>

                    </div>

                @else

                    <h3>
                        Créez votre CV
                    </h3>

                    <p>
                        Inscrivez-vous pour créer votre profil
                        professionnel et présenter vos informations
                        aux visiteurs de votre CV.
                    </p>

                    <div class="buttons" style="justify-content: flex-start;">

                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Créer mon compte
                        </a>

                    </div>

                @endauth

            </div>

            <div class="contact-form">

                <form action="{{ route('messages.store') }}" method="POST">

                    @csrf

                    <div class="form-group">

                        <label for="nom">
                            Nom
                        </label>

                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            placeholder="Votre nom"
                            value="{{ old('nom') }}"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="votre@email.com"
                            value="{{ old('email') }}"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label for="telephone">
                            Numéro de téléphone
                        </label>

                        <input
                            type="tel"
                            id="telephone"
                            name="telephone"
                            placeholder="Votre numéro de téléphone"
                            value="{{ old('telephone') }}"
                        >

                    </div>

                    <div class="form-group">

                        <label for="message">
                            Message
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            placeholder="Votre message..."
                            required
                        >{{ old('message') }}</textarea>

                    </div>

                    <button type="submit" class="contact-button">
                        Envoyer le message
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================= --}}
{{-- FOOTER --}}
{{-- ========================================================= --}}

<footer class="footer">

    <div class="footer-container">

        <div class="footer-logo">
            MON CV
        </div>

        @auth

            <p>
                {{ Auth::user()->name }}
                —
                {{ $cv->profession ?: 'Profession à renseigner' }}
            </p>

        @else

            <p>
                Créez votre CV professionnel et présentez votre parcours.
            </p>

        @endauth

        <div class="footer-links">

            <a href="#accueil">Accueil</a>
            <a href="#profil">Profil</a>
            <a href="#experience">Expérience</a>
            <a href="#formation">Formation</a>
            <a href="#langues">Langues</a>
            <a href="#contact">Contact</a>

        </div>

        <div class="footer-bottom">

            @auth
                © {{ date('Y') }} {{ Auth::user()->name }} — Tous droits réservés.
            @else
                © {{ date('Y') }} Mon CV — Tous droits réservés.
            @endauth

        </div>

    </div>

</footer>

</body>
</html>
