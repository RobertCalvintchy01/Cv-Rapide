<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier une langue — Mon CV</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f8;
            color: #111827;
        }

        .header {
            background: #111827;
            color: white;
            padding: 25px 20px;
        }

        .header-content {
            max-width: 800px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 25px;
        }

        .header p {
            margin: 6px 0 0;
            color: #d6a85f;
        }

        .back-link {
            color: white;
            text-decoration: none;
            border: 1px solid #d6a85f;
            padding: 10px 16px;
            border-radius: 6px;
        }

        .back-link:hover {
            background: #d6a85f;
            color: #111827;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 16px;
            background: white;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #d6a85f;
        }

        .error {
            color: #b91c1c;
            font-size: 14px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-save,
        .btn-cancel {
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .btn-save {
            background: #d6a85f;
            color: #111827;
        }

        .btn-save:hover {
            background: #c39550;
        }

        .btn-cancel {
            background: #111827;
            color: white;
        }

        @media (max-width: 600px) {
            .header-content {
                flex-direction: column;
                align-items: stretch;
            }

            .back-link {
                text-align: center;
            }

            .card {
                padding: 22px;
            }

            .actions {
                flex-direction: column;
            }

            .btn-save,
            .btn-cancel {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="header-content">

            <div>
                <h1>Mon CV</h1>
                <p>Modifier une langue</p>
            </div>

            <a href="{{ route('langues.index') }}" class="back-link">
                ← Retour aux langues
            </a>

        </div>
    </header>

    <main class="container">

        <div class="card">

            <h2>Modifier la langue</h2>

            <form action="{{ route('langues.update', $langue) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label for="nom">
                        Langue
                    </label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        value="{{ old('nom', $langue->nom) }}"
                        placeholder="Exemple : Français"
                        required
                    >

                    @error('nom')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="niveau">
                        Niveau
                    </label>

                    <select id="niveau" name="niveau" required>

                        <option value="">
                            Sélectionnez votre niveau
                        </option>

                        <option value="Débutant" {{ old('niveau', $langue->niveau) == 'Débutant' ? 'selected' : '' }}>
                            Débutant
                        </option>

                        <option value="Intermédiaire" {{ old('niveau', $langue->niveau) == 'Intermédiaire' ? 'selected' : '' }}>
                            Intermédiaire
                        </option>

                        <option value="Avancé" {{ old('niveau', $langue->niveau) == 'Avancé' ? 'selected' : '' }}>
                            Avancé
                        </option>

                        <option value="Courant" {{ old('niveau', $langue->niveau) == 'Courant' ? 'selected' : '' }}>
                            Courant
                        </option>

                        <option value="Bilingue" {{ old('niveau', $langue->niveau) == 'Bilingue' ? 'selected' : '' }}>
                            Bilingue
                        </option>

                        <option value="Langue maternelle" {{ old('niveau', $langue->niveau) == 'Langue maternelle' ? 'selected' : '' }}>
                            Langue maternelle
                        </option>

                    </select>

                    @error('niveau')
                        <div class="error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="actions">

                    <button type="submit" class="btn-save">
                        Enregistrer les modifications
                    </button>

                    <a href="{{ route('langues.index') }}" class="btn-cancel">
                        Annuler
                    </a>

                </div>

            </form>

        </div>

    </main>

</body>
</html>