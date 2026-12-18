<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajouter une expérience — CV</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #111827;
            min-height: 100vh;
        }

        .header {
            background: #111827;
            color: white;
            padding: 20px 40px;
        }

        .header-inner {
            max-width: 900px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            color: #d6a85f;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .back-link {
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 8px;
            transition: 0.3s;
        }

        .back-link:hover {
            background: #d6a85f;
            color: #111827;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .required {
            color: #dc2626;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            background: white;
            color: #111827;
            outline: none;
        }

        input:focus,
        textarea:focus {
            border-color: #d6a85f;
            box-shadow: 0 0 0 3px rgba(214,168,95,0.15);
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: #f5f6f8;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .checkbox-container input {
            width: auto;
            cursor: pointer;
        }

        .checkbox-container label {
            margin: 0;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 6px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            border: none;
            padding: 13px 22px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-primary {
            background: #d6a85f;
            color: #111827;
        }

        .btn-primary:hover {
            background: #b88c45;
        }

        .btn-secondary {
            background: #111827;
            color: white;
        }

        .btn-secondary:hover {
            background: #263247;
        }

        @media (max-width: 700px) {
            .header {
                padding: 18px 20px;
            }

            .header-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .card {
                padding: 25px 20px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="header-inner">

        <a href="{{ route('home') }}" class="logo">
            MON CV
        </a>

        <a href="{{ route('experiences.index') }}" class="back-link">
            ← Mes expériences
        </a>

    </div>
</header>

<main class="container">

    <div class="card">

        <h1>Ajouter une expérience</h1>

        <p class="subtitle">
            Ajoutez une expérience professionnelle à votre CV.
        </p>

        <form action="{{ route('experiences.store') }}" method="POST">

            @csrf

            <div class="form-group">

                <label for="poste">
                    Poste <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="poste"
                    name="poste"
                    value="{{ old('poste') }}"
                    placeholder="Ex. Développeur Web"
                    required
                >

                @error('poste')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="row">

                <div class="form-group">

                    <label for="entreprise">
                        Entreprise
                    </label>

                    <input
                        type="text"
                        id="entreprise"
                        name="entreprise"
                        value="{{ old('entreprise') }}"
                        placeholder="Ex. ABC Technologies"
                    >

                    @error('entreprise')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="lieu">
                        Lieu
                    </label>

                    <input
                        type="text"
                        id="lieu"
                        name="lieu"
                        value="{{ old('lieu') }}"
                        placeholder="Ex. Lyon, France"
                    >

                    @error('lieu')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            <div class="row">

                <div class="form-group">

                    <label for="date_debut">
                        Date de début
                    </label>

                    <input
                        type="date"
                        id="date_debut"
                        name="date_debut"
                        value="{{ old('date_debut') }}"
                    >

                    @error('date_debut')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="date_fin">
                        Date de fin
                    </label>

                    <input
                        type="date"
                        id="date_fin"
                        name="date_fin"
                        value="{{ old('date_fin') }}"
                    >

                    @error('date_fin')
                        <div class="error">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            <div class="checkbox-container">

                <input
                    type="checkbox"
                    id="en_cours"
                    name="en_cours"
                    value="1"
                    {{ old('en_cours') ? 'checked' : '' }}
                >

                <label for="en_cours">
                    Je travaille actuellement dans cette entreprise
                </label>

            </div>

            <div class="form-group">

                <label for="description">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Décrivez vos missions, responsabilités et réalisations..."
                >{{ old('description') }}</textarea>

                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="buttons">

                <a
                    href="{{ route('experiences.index') }}"
                    class="btn btn-secondary"
                >
                    Annuler
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Enregistrer l'expérience
                </button>

            </div>

        </form>

    </div>

</main>

</body>
</html>