<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

```
<title>Ajouter une compétence — Mon CV</title>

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
        max-width: 750px;
        margin: 45px auto;
        padding: 0 20px;
    }

    .card {
        background: white;
        border-radius: 15px;
        padding: 35px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    h1 {
        color: #111827;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .subtitle {
        color: #6b7280;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 22px;
    }

    label {
        display: block;
        font-weight: bold;
        color: #374151;
        margin-bottom: 9px;
    }

    .required {
        color: #dc2626;
    }

    input,
    select,
    textarea {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 15px;
        font-family: inherit;
        background: white;
        color: #111827;
    }

    input:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #d6a85f;
        box-shadow: 0 0 0 3px rgba(214, 168, 95, 0.15);
    }

    textarea {
        min-height: 120px;
        resize: vertical;
    }

    .help {
        font-size: 13px;
        color: #6b7280;
        margin-top: 7px;
    }

    .error-box {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 22px;
    }

    .error-box ul {
        padding-left: 20px;
        margin-top: 8px;
    }

    .actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 30px;
    }

    .button {
        display: inline-block;
        padding: 13px 22px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-size: 15px;
        font-weight: bold;
        text-align: center;
        cursor: pointer;
    }

    .button-primary {
        background: #d6a85f;
        color: #111827;
    }

    .button-primary:hover {
        background: #c2964e;
    }

    .button-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .button-secondary:hover {
        background: #d1d5db;
    }

    @media (max-width: 600px) {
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

        h1 {
            font-size: 24px;
        }

        .actions {
            flex-direction: column;
        }

        .button {
            width: 100%;
        }
    }
</style>
```

</head>

<body>

<header class="header">
    <div class="header-container">
        <div class="logo">MON CV</div>

```
    <a href="{{ route('competences.index') }}" class="back-link">
        ← Retour à mes compétences
    </a>
</div>
```

</header>

<main class="container">
    <div class="card">

```
    <h1>Ajouter une compétence</h1>

    <p class="subtitle">
        Ajoutez une compétence professionnelle à votre CV.
        Les champs marqués d'un <span class="required">*</span> sont obligatoires.
    </p>

    @if($errors->any())
        <div class="error-box">
            <strong>Veuillez corriger les erreurs suivantes :</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('competences.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nom">
                Nom de la compétence <span class="required">*</span>
            </label>

            <input
                type="text"
                id="nom"
                name="nom"
                value="{{ old('nom') }}"
                placeholder="Ex. : PHP, Laravel, JavaScript"
                maxlength="255"
                required
            >
        </div>

        <div class="form-group">
            <label for="niveau">Niveau de maîtrise</label>

            <select id="niveau" name="niveau">
                <option value="">-- Sélectionner un niveau --</option>

                <option value="Débutant" {{ old('niveau') === 'Débutant' ? 'selected' : '' }}>
                    Débutant
                </option>

                <option value="Intermédiaire" {{ old('niveau') === 'Intermédiaire' ? 'selected' : '' }}>
                    Intermédiaire
                </option>

                <option value="Avancé" {{ old('niveau') === 'Avancé' ? 'selected' : '' }}>
                    Avancé
                </option>

                <option value="Expert" {{ old('niveau') === 'Expert' ? 'selected' : '' }}>
                    Expert
                </option>
            </select>

            <p class="help">
                Choisissez le niveau qui correspond à votre maîtrise réelle.
            </p>
        </div>

        <div class="form-group">
            <label for="description">Description (facultative)</label>

            <textarea
                id="description"
                name="description"
                placeholder="Ex. : Création de sites web et développement d'applications avec Laravel."
            >{{ old('description') }}</textarea>
        </div>

        <div class="actions">
            <button type="submit" class="button button-primary">
                Enregistrer la compétence
            </button>

            <a href="{{ route('competences.index') }}" class="button button-secondary">
                Annuler
            </a>
        </div>

    </form>

</div>


</main>

</body>
</html>
