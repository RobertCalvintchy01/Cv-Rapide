<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes formations — CV</title>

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
            max-width: 1100px;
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
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .title-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 16px;
        }

        .btn {
            display: inline-block;
            background: #d6a85f;
            color: #111827;
            text-decoration: none;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #b88c45;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            padding: 15px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .empty {
            background: white;
            padding: 50px 30px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        }

        .empty-icon {
            font-size: 50px;
            margin-bottom: 15px;
        }

        .empty h2 {
            margin-bottom: 10px;
        }

        .empty p {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .formation-card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            border-left: 4px solid #d6a85f;
        }

        .formation-top {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 15px;
        }

        .formation-title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .school {
            color: #d6a85f;
            font-weight: bold;
        }

        .details {
            color: #6b7280;
            margin-top: 7px;
            font-size: 14px;
        }

        .date {
            color: #6b7280;
            font-size: 14px;
            white-space: nowrap;
        }

        .current {
            display: inline-block;
            background: #111827;
            color: white;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12px;
            margin-left: 5px;
        }

        .description {
            color: #374151;
            line-height: 1.7;
            margin-top: 15px;
            white-space: pre-line;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
        }

        .btn-edit {
            background: #111827;
            color: white;
        }

        .btn-edit:hover {
            background: #263247;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-delete:hover {
            background: #b91c1c;
        }

        .delete-form {
            margin: 0;
        }

        @media (max-width: 700px) {

            .header {
                padding: 18px 20px;
            }

            .header-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .title-section {
                flex-direction: column;
                align-items: flex-start;
            }

            .formation-top {
                flex-direction: column;
            }

            .date {
                white-space: normal;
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

        <a href="{{ route('account') }}" class="back-link">
            ← Mon compte
        </a>

    </div>

</header>


<main class="container">

    <div class="title-section">

        <div>

            <h1>
                Mes formations
            </h1>

            <p class="subtitle">
                Gérez les formations qui apparaîtront sur votre CV.
            </p>

        </div>

        <a
            href="{{ route('formations.create') }}"
            class="btn"
        >
            + Ajouter une formation
        </a>

    </div>


    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif


    @if($formations->isEmpty())

        <div class="empty">

            <div class="empty-icon">
                🎓
            </div>

            <h2>
                Aucune formation pour le moment
            </h2>

            <p>
                Ajoutez votre première formation pour commencer
                à construire votre parcours académique.
            </p>

            <a
                href="{{ route('formations.create') }}"
                class="btn"
            >
                Ajouter ma première formation
            </a>

        </div>

    @else

        @foreach($formations as $formation)

            <div class="formation-card">

                <div class="formation-top">

                    <div>

                        <div class="formation-title">
                            {{ $formation->diplome }}
                        </div>


                        @if($formation->etablissement)

                            <div class="school">
                                {{ $formation->etablissement }}
                            </div>

                        @endif


                        @if($formation->lieu)

                            <div class="details">
                                📍 {{ $formation->lieu }}
                            </div>

                        @endif

                    </div>


                    <div class="date">

                        @if($formation->date_debut)
                            {{ $formation->date_debut->format('m/Y') }}
                        @endif


                        @if($formation->date_debut || $formation->date_fin)
                            —
                        @endif


                        @if($formation->en_cours)

                            Aujourd'hui

                            <span class="current">
                                En cours
                            </span>

                        @elseif($formation->date_fin)

                            {{ $formation->date_fin->format('m/Y') }}

                        @endif

                    </div>

                </div>


                @if($formation->description)

                    <div class="description">
                        {{ $formation->description }}
                    </div>

                @endif


                <div class="actions">

                    <a
                        href="{{ route('formations.edit', $formation) }}"
                        class="btn btn-edit"
                    >
                        Modifier
                    </a>


                    <form
                        action="{{ route('formations.destroy', $formation) }}"
                        method="POST"
                        class="delete-form"
                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette formation ?');"
                    >

                        @csrf

                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-delete"
                        >
                            Supprimer
                        </button>

                    </form>

                </div>

            </div>

        @endforeach

    @endif

</main>

</body>
</html>