<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajouter une formation — CV</title>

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
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        h1 {
            font-size: 30px;
            margin-bottom: 10px;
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
            outline: none;
        }

        input:focus,
        textarea:focus {
            border-color: #d6a85f;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 5px;
        }

        .checkbox input {
            width: auto;
        }

        .checkbox label {
            margin: 0;
            font-weight: normal;
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 15px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .error-box ul {
            margin-left: 20px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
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

        @media (max-width: 600px) {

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

            .actions {
                flex-direction: column;
            }

            .actions .btn {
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

        <a href="{{ route('formations.index') }}" class="back-link">
            ← Mes formations
        </a>

    </div>

</header>


<main class="container">

    <div class="card">

        <h1>
            Ajouter une formation
        </h1>

        <p class="subtitle">
            Ajoutez une formation qui apparaîtra sur votre CV.
        </p>


        @if($errors->any())

            <div class="error-box">

                <strong>
                    Attention :
                </strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            action="{{ route('formations.store') }}"
            method="POST"
        >

            @csrf


            <div class="form-group">

                <label for="diplome">
                    Diplôme / Formation
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="diplome"
                    name="diplome"
                    value="{{ old('diplome') }}"
                    placeholder="Exemple : Master en Informatique"
                    required
                >

            </div>


            <div class="form-group">

                <label for="etablissement">
                    Établissement
                </label>

                <input
                    type="text"
                    id="etablissement"
                    name="etablissement"
                    value="{{ old('etablissement') }}"
                    placeholder="Exemple : Université de Casablanca"
                >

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
                    placeholder="Exemple : Casablanca, Maroc"
                >

            </div>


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

            </div>


            <div class="form-group">

                <div class="checkbox">

                    <input
                        type="checkbox"
                        id="en_cours"
                        name="en_cours"
                        value="1"
                        {{ old('en_cours') ? 'checked' : '' }}
                    >

                    <label for="en_cours">
                        Cette formation est toujours en cours
                    </label>

                </div>

            </div>


            <div class="form-group">

                <label for="description">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Décrivez votre formation, les matières étudiées, spécialisation, diplôme obtenu, etc."
                >{{ old('description') }}</textarea>

            </div>


            <div class="actions">

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Enregistrer la formation
                </button>

                <a
                    href="{{ route('formations.index') }}"
                    class="btn btn-secondary"
                >
                    Annuler
                </a>

            </div>

        </form>

    </div>

</main>

</body>
</html>