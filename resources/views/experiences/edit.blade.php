<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une expérience — Mon CV</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #111827;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 25px;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="date"],
        textarea {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font: inherit;
        }

        .dates {
            display: flex;
            gap: 15px;
        }

        .dates .field {
            flex: 1;
            min-width: 0;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
        }

        .checkbox-label input {
            width: 17px;
            height: 17px;
        }

        .errors {
            margin-bottom: 20px;
            padding: 15px;
            color: #991b1b;
            background: #fee2e2;
            border-radius: 8px;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .button {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .save {
            background: #111827;
            color: #fff;
        }

        .cancel {
            background: #e5e7eb;
            color: #111827;
        }

        @media (max-width: 550px) {
            .container {
                padding: 20px;
            }

            .dates {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Modifier une expérience</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('experiences.update', $experience) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="poste">Poste occupé *</label>
            <input
                type="text"
                id="poste"
                name="poste"
                value="{{ old('poste', $experience->poste) }}"
                required
            >
        </div>

        <div class="field">
            <label for="entreprise">Entreprise *</label>
            <input
                type="text"
                id="entreprise"
                name="entreprise"
                value="{{ old('entreprise', $experience->entreprise) }}"
                required
            >
        </div>

        <div class="field">
            <label for="lieu">Lieu</label>
            <input
                type="text"
                id="lieu"
                name="lieu"
                value="{{ old('lieu', $experience->lieu) }}"
            >
        </div>

        <div class="dates">
            <div class="field">
                <label for="date_debut">Date de début *</label>
                <input
                    type="date"
                    id="date_debut"
                    name="date_debut"
                    value="{{ old('date_debut', $experience->date_debut ? \Carbon\Carbon::parse($experience->date_debut)->format('Y-m-d') : '') }}"
                    required
                >
            </div>

            <div class="field">
                <label for="date_fin">Date de fin</label>
                <input
                    type="date"
                    id="date_fin"
                    name="date_fin"
                    value="{{ old('date_fin', $experience->date_fin ? \Carbon\Carbon::parse($experience->date_fin)->format('Y-m-d') : '') }}"
                >
            </div>
        </div>

        <div class="field">
            <label class="checkbox-label">
                <input
                    type="checkbox"
                    name="en_cours"
                    value="1"
                    {{ old('en_cours', $experience->en_cours) ? 'checked' : '' }}
                >
                Je travaille encore dans cette entreprise
            </label>
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                rows="5"
            >{{ old('description', $experience->description) }}</textarea>
        </div>

        <div class="actions">
            <button type="submit" class="button save">
                Enregistrer les modifications
            </button>

            <a href="{{ route('experiences.index') }}" class="button cancel">
                Annuler
            </a>
        </div>
    </form>

</div>

</body>
</html>
