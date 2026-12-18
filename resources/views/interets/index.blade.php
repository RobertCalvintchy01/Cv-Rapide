<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes intérêts — Mon CV</title>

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
            max-width: 900px;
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
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .interest {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eeeeee;
        }

        .interest:last-child {
            border-bottom: none;
        }

        .interest-name {
            font-size: 16px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .button {
            display: inline-block;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 14px;
            cursor: pointer;
        }

        .button-add {
            background: #d6a85f;
            color: #111827;
            font-weight: bold;
        }

        .button-edit {
            background: #111827;
            color: white;
        }

        .button-delete {
            background: #dc2626;
            color: white;
        }

        .button-back {
            background: #e5e7eb;
            color: #111827;
        }

        .empty {
            text-align: center;
            padding: 30px 10px;
            color: #777777;
        }

        form {
            display: inline;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .interest {
                align-items: flex-start;
                flex-direction: column;
            }

            .actions {
                width: 100%;
            }

            .actions .button {
                flex: 1;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Mes intérêts</h1>
        <p>Gérez les centres d’intérêt affichés sur votre CV.</p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <a href="{{ route('interets.create') }}" class="button button-add">
            + Ajouter un intérêt
        </a>

        <a href="{{ route('account') }}" class="button button-back">
            ← Retour à mon compte
        </a>

    </div>

    <div class="card">

        @forelse($interets as $interet)

            <div class="interest">

                <div class="interest-name">
                    {{ $interet->nom }}
                </div>

                <div class="actions">

                    <a href="{{ route('interets.edit', $interet) }}"
                       class="button button-edit">
                        Modifier
                    </a>

                    <form action="{{ route('interets.destroy', $interet) }}"
                          method="POST"
                          onsubmit="return confirm('Voulez-vous vraiment supprimer cet intérêt ?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="button button-delete">
                            Supprimer
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="empty">
                <p>Aucun intérêt n’a encore été ajouté.</p>
                <p>Ajoutez vos centres d’intérêt pour les afficher sur votre CV.</p>
            </div>

        @endforelse

    </div>

</div>

</body>

</html>

