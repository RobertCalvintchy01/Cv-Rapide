<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

```
<title>Mes compétences — Mon CV</title>

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background: #f5f6f8;
        color: #111827;
    }

    .container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .small-title {
        font-size: 14px;
        color: #d6a85f;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    h1 {
        font-size: 32px;
        color: #111827;
    }

    .subtitle {
        margin-top: 8px;
        color: #6b7280;
        font-size: 15px;
    }

    .buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .button {
        display: inline-block;
        padding: 12px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
    }

    .button-account {
        background: #111827;
        color: white;
    }

    .button-add {
        background: #d6a85f;
        color: #111827;
    }

    .message-success {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .message-error {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .empty {
        background: white;
        border-radius: 14px;
        padding: 60px 25px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .empty-icon {
        font-size: 50px;
        margin-bottom: 15px;
    }

    .empty h2 {
        margin-bottom: 10px;
        color: #111827;
    }

    .empty p {
        margin-bottom: 25px;
        color: #6b7280;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .card {
        background: white;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .card h2 {
        margin-bottom: 10px;
        color: #111827;
        font-size: 21px;
    }

    .level {
        display: inline-block;
        background: #f5f6f8;
        color: #a87532;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .description {
        color: #6b7280;
        line-height: 1.6;
        margin: 5px 0 20px;
    }

    .card-buttons {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .edit-button {
        flex: 1;
        text-align: center;
        padding: 10px;
        border-radius: 7px;
        text-decoration: none;
        background: #111827;
        color: white;
        font-weight: 600;
    }

    .delete-form {
        flex: 1;
    }

    .delete-button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 7px;
        background: #f3f4f6;
        color: #991b1b;
        font-weight: 600;
        cursor: pointer;
    }

    @media (max-width: 600px) {

        .container {
            padding: 25px 15px;
        }

        h1 {
            font-size: 27px;
        }

        .header {
            align-items: flex-start;
        }

        .buttons {
            width: 100%;
        }

        .button {
            text-align: center;
            width: 100%;
        }

        .card-buttons {
            flex-direction: column;
        }
    }
</style>
```

</head>

<body>

<div class="container">

```
<div class="header">

    <div>
        <div class="small-title">
            MON CV
        </div>

        <h1>
            Mes compétences
        </h1>

        <p class="subtitle">
            Gérez les compétences affichées sur votre CV.
        </p>
    </div>

    <div class="buttons">

        <a href="{{ route('account') }}" class="button button-account">
            ← Mon compte
        </a>

        <a href="{{ route('competences.create') }}" class="button button-add">
            + Ajouter une compétence
        </a>

    </div>

</div>

@if(session('success'))

    <div class="message-success">
        {{ session('success') }}
    </div>

@endif

@if($errors->any())

    <div class="message-error">

        <strong>Une erreur est survenue :</strong>

        <ul style="margin: 8px 0 0 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

@if($competences->isEmpty())

    <div class="empty">

        <div class="empty-icon">
            🛠️
        </div>

        <h2>
            Aucune compétence pour le moment
        </h2>

        <p>
            Ajoutez vos compétences professionnelles pour les afficher sur votre CV.
        </p>

        <a href="{{ route('competences.create') }}" class="button button-add">
            Ajouter ma première compétence
        </a>

    </div>

@else

    <div class="cards">

        @foreach($competences as $competence)

            <div class="card">

                <h2>
                    {{ $competence->nom }}
                </h2>

                @if($competence->niveau)

                    <div class="level">
                        {{ $competence->niveau }}
                    </div>

                @endif

                @if($competence->description)

                    <p class="description">
                        {{ $competence->description }}
                    </p>

                @endif

                <div class="card-buttons">

                    <a href="{{ route('competences.edit', $competence) }}"
                       class="edit-button">
                        Modifier
                    </a>

                    <form
                        action="{{ route('competences.destroy', $competence) }}"
                        method="POST"
                        class="delete-form"
                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette compétence ?');"
                    >

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-button">
                            Supprimer
                        </button>

                    </form>

                </div>

            </div>

        @endforeach

    </div>

@endif
```

</div>

</body>
</html>
