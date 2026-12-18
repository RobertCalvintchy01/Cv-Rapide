<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier un intérêt — Mon CV</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #111827;
        }

        .container {
            max-width: 650px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .header {
            background: #111827;
            color: white;
            padding: 25px 30px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 26px;
        }

        .header p {
            margin: 0;
            color: #d1d5db;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #d6a85f;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .button {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        .button-save {
            background: #d6a85f;
            color: #111827;
            font-weight: bold;
        }

        .button-back {
            background: #e5e7eb;
            color: #111827;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .card {
                padding: 20px;
            }

            .buttons {
                flex-direction: column;
            }

            .button {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Modifier un intérêt</h1>
        <p>Modifiez ce centre d’intérêt sur votre CV.</p>
    </div>

    <div class="card">

        @if($errors->any())

            <div class="error">
                <ul style="margin: 0; padding-left: 20px;">

                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>
            </div>

        @endif

        <form action="{{ route('interets.update', $interet) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="nom">
                    Centre d’intérêt
                </label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="{{ old('nom', $interet->nom) }}"
                    placeholder="Exemple : Photographie"
                    maxlength="100"
                    required
                >

            </div>

            <div class="buttons">

                <button type="submit" class="button button-save">
                    Enregistrer les modifications
                </button>

                <a href="{{ route('interets.index') }}"
                   class="button button-back">
                    Annuler
                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>

