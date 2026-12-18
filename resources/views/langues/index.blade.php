<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes langues — Mon CV</title>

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
            max-width: 1100px;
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
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .top h2 {
            margin: 0;
            font-size: 25px;
        }

        .btn-add {
            background: #d6a85f;
            color: #111827;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 6px;
            font-weight: bold;
        }

        .btn-add:hover {
            background: #c39550;
        }

        .message {
            background: #e8f7ed;
            color: #246b3a;
            border: 1px solid #b9dfc5;
            padding: 14px 18px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .empty {
            background: white;
            border-radius: 10px;
            padding: 45px 25px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .empty h3 {
            margin-top: 0;
        }

        .empty p {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .languages {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .language-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
            border-left: 4px solid #d6a85f;
        }

        .language-card h3 {
            margin: 0 0 8px;
            font-size: 21px;
        }

        .level {
            color: #6b7280;
            margin-bottom: 18px;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-edit,
        .btn-delete {
            border: none;
            padding: 9px 14px;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-edit {
            background: #111827;
            color: white;
        }

        .btn-delete {
            background: #b91c1c;
            color: white;
        }

        @media (max-width: 700px) {
            .header-content,
            .top {
                flex-direction: column;
                align-items: stretch;
            }

            .back-link,
            .btn-add {
                text-align: center;
            }

            .languages {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="header-content">
            <div>
                <h1>Mon CV</h1>
                <p>Gestion de mes langues</p>
            </div>

            <a href="{{ route('account') }}" class="back-link">
                ← Retour à mon compte
            </a>
        </div>
    </header>

    <main class="container">

        <div class="top">
            <h2>Mes langues</h2>

            <a href="{{ route('langues.create') }}" class="btn-add">
                + Ajouter une langue
            </a>
        </div>

        @if(session('success'))
            <div class="message">
                {{ session('success') }}
            </div>
        @endif

        @if($langues->isEmpty())

            <div class="empty">
                <h3>Aucune langue enregistrée</h3>

                <p>
                    Ajoutez vos langues afin qu'elles puissent apparaître
                    automatiquement sur votre CV.
                </p>

                <a href="{{ route('langues.create') }}" class="btn-add">
                    + Ajouter ma première langue
                </a>
            </div>

        @else

            <div class="languages">

                @foreach($langues as $langue)

                    <div class="language-card">

                        <h3>{{ $langue->nom }}</h3>

                        <div class="level">
                            Niveau : <strong>{{ $langue->niveau }}</strong>
                        </div>

                        <div class="actions">

                            <a
                                href="{{ route('langues.edit', $langue) }}"
                                class="btn-edit"
                            >
                                Modifier
                            </a>

                            <form
                                action="{{ route('langues.destroy', $langue) }}"
                                method="POST"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer cette langue ?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Supprimer
                                </button>
                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </main>

</body>
</html>