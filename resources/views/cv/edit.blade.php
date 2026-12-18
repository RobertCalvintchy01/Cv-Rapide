<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Modifier mon CV — MON CV</title>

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

    header {
        background: #111827;
        color: white;
        padding: 20px 30px;
    }

    .header-container {
        max-width: 1000px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 24px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    .back-link {
        color: #d6a85f;
        text-decoration: none;
        font-weight: bold;
    }

    .back-link:hover {
        color: white;
    }

    main {
        max-width: 800px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .card {
        background: white;
        border-radius: 15px;
        padding: 35px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    h1 {
        font-size: 30px;
        margin-bottom: 10px;
        color: #111827;
    }

    .subtitle {
        color: #6b7280;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 24px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #111827;
    }

    .required {
        color: #b91c1c;
    }

    input,
    textarea {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 16px;
        font-family: inherit;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    input:focus,
    textarea:focus {
        outline: none;
        border-color: #d6a85f;
        box-shadow: 0 0 0 3px rgba(214, 168, 95, 0.15);
    }

    textarea {
        min-height: 180px;
        resize: vertical;
        line-height: 1.6;
    }

    .photo-preview {
        margin-top: 15px;
    }

    .photo-preview img {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #d6a85f;
        display: block;
    }

    .photo-help {
        margin-top: 8px;
        color: #6b7280;
        font-size: 13px;
    }

    .error {
        margin-top: 7px;
        color: #b91c1c;
        font-size: 14px;
    }

    .success {
        background: #ecfdf5;
        color: #166534;
        border: 1px solid #bbf7d0;
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .buttons {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn {
        display: inline-block;
        padding: 13px 22px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        font-family: inherit;
        transition: 0.2s;
    }

    .btn-save {
        background: #d6a85f;
        color: #111827;
    }

    .btn-save:hover {
        background: #c4954d;
    }

    .btn-back {
        background: #e5e7eb;
        color: #111827;
    }

    .btn-back:hover {
        background: #d1d5db;
    }

    @media (max-width: 600px) {
        header {
            padding: 18px 20px;
        }

        .header-container {
            flex-direction: column;
            gap: 12px;
            text-align: center;
        }

        main {
            margin: 30px auto;
            padding: 0 15px;
        }

        .card {
            padding: 25px 20px;
        }

        h1 {
            font-size: 25px;
        }

        .buttons {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>


</head>

<body>

<header>
    <div class="header-container">
        <div class="logo">MON CV</div>


    <a href="{{ route('account') }}" class="back-link">
        ← Mon compte
    </a>
</div>


</header>

<main>


<div class="card">

    <h1>Modifier mon CV</h1>

    <p class="subtitle">
        Modifiez les informations principales de votre CV.
        Vous pouvez également ajouter votre photo de profil.
    </p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form
        action="{{ route('cv.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="titre">
                Titre du CV
            </label>

            <input
                type="text"
                id="titre"
                name="titre"
                value="{{ old('titre', $cv->titre ?? '') }}"
                placeholder="Exemple : Mon CV professionnel"
            >

            @error('titre')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="profession">
                Profession <span class="required">*</span>
            </label>

            <input
                type="text"
                id="profession"
                name="profession"
                value="{{ old('profession', $cv->profession ?? '') }}"
                placeholder="Exemple : Développeur Web Full Stack"
                required
            >

            @error('profession')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="ville">
                Ville
            </label>

            <input
                type="text"
                id="ville"
                name="ville"
                value="{{ old('ville', $cv->ville ?? '') }}"
                placeholder="Exemple : Casablanca"
            >

            @error('ville')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="telephone">
                Téléphone
            </label>

            <input
                type="tel"
                id="telephone"
                name="telephone"
                value="{{ old('telephone', $cv->telephone ?? '') }}"
                placeholder="Exemple : +212 6 12 34 56 78"
            >

            @error('telephone')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">
                Présentation
            </label>

            <textarea
                id="description"
                name="description"
                placeholder="Présentez-vous en quelques lignes..."
            >{{ old('description', $cv->description ?? '') }}</textarea>

            @error('description')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">

            <label for="photo">
                Photo de profil
            </label>

            <input
                type="file"
                id="photo"
                name="photo"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <div class="photo-help">
                Formats acceptés : JPG, JPEG, PNG ou WEBP — maximum 2 Mo.
            </div>

            @if($cv && $cv->photo)
                <div class="photo-preview">
                    <img
                        src="{{ asset('storage/' . $cv->photo) }}"
                        alt="Photo de profil"
                    >
                </div>
            @endif

            @error('photo')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="buttons">

            <button type="submit" class="btn btn-save">
                Enregistrer mon CV
            </button>

            <a href="{{ route('account') }}" class="btn btn-back">
                Annuler
            </a>

        </div>

    </form>

</div>


</main>

</body>
</html>
