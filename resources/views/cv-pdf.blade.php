<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 0;
            size: A4 portrait;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            background: #ffffff;
            color: #222222;
            font-size: 11px;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        /* =========================
           COLONNE GAUCHE
        ========================= */

        .sidebar {
            width: 31%;
            background: #111827;
            color: #ffffff;
            vertical-align: top;
            padding: 28px 20px;
        }

        .photo-container {
            text-align: center;
            margin-bottom: 25px;
        }

        .photo {
            width: 125px;
            height: 125px;
            border-radius: 50%;
            border: 4px solid #d6a85f;
            overflow: hidden;
            margin: 0 auto;
            background: #ffffff;
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            background: #d6a85f;
            color: #111827;
            text-align: center;
            padding-top: 45px;
            font-size: 28px;
        }

        .side-title {
            color: #d6a85f;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #d6a85f;
            padding-bottom: 6px;
            margin-top: 22px;
            margin-bottom: 12px;
        }

        .contact-item {
            margin-bottom: 10px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .contact-label {
            color: #d6a85f;
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
        }

        .language-item,
        .interest-item {
            margin-bottom: 13px;
        }

        .language-name,
        .interest-name {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 3px;
        }

        .language-level {
            color: #d6a85f;
            font-size: 9px;
        }

        .empty-side {
            color: #cccccc;
            font-size: 9px;
            line-height: 1.5;
        }

        /* =========================
           COLONNE DROITE
        ========================= */

        .content {
            width: 69%;
            vertical-align: top;
            padding: 30px 28px;
            background: #ffffff;
        }

        .name {
            margin: 0;
            color: #111827;
            font-size: 25px;
            font-weight: bold;
            line-height: 1.2;
        }

        .profession {
            color: #d6a85f;
            font-size: 13px;
            font-weight: bold;
            margin-top: 7px;
            margin-bottom: 18px;
        }

        .intro {
            color: #555555;
            font-size: 10px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .section {
            margin-bottom: 22px;
        }

        .section-title {
            color: #111827;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 2px solid #d6a85f;
            padding-bottom: 5px;
            margin-bottom: 14px;
        }

        .experience,
        .formation {
            margin-bottom: 17px;
        }

        .item-title {
            color: #111827;
            font-size: 11.5px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .item-company {
            color: #d6a85f;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .item-date {
            color: #777777;
            font-size: 9px;
            margin-bottom: 6px;
        }

        .item-location {
            color: #777777;
            font-size: 9px;
            margin-bottom: 5px;
        }

        .item-description {
            color: #555555;
            font-size: 9.5px;
            line-height: 1.6;
        }

        .empty-content {
            color: #777777;
            font-size: 9.5px;
            line-height: 1.5;
        }

        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #dddddd;
            color: #888888;
            font-size: 8px;
            text-align: center;
        }
    </style>
</head>

<body>

@php
    $photoData = null;

    if ($cv && $cv->photo) {
        $photoPath = storage_path('app/public/' . $cv->photo);

        if (file_exists($photoPath)) {
            $extension = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));

            $mime = match ($extension) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                default => null,
            };

            if ($mime) {
                $photoData = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($photoPath));
            }
        }
    }
@endphp

<div class="page">

    <table class="main-table">

        <tr>

            {{-- =========================
                 COLONNE GAUCHE
            ========================== --}}
            <td class="sidebar">

                {{-- PHOTO --}}
                <div class="photo-container">

                    <div class="photo">

                        @if($photoData)

                            <img src="{{ $photoData }}" alt="Photo de profil">

                        @else

                            <div class="photo-placeholder">
                                👤
                            </div>

                        @endif

                    </div>

                </div>


                {{-- CONTACT --}}
                <div class="side-title">
                    Contact
                </div>

                @if($cv && $cv->telephone)

                    <div class="contact-item">

                        <span class="contact-label">
                            Téléphone
                        </span>

                        {{ $cv->telephone }}

                    </div>

                @endif


                @if($user->email)

                    <div class="contact-item">

                        <span class="contact-label">
                            Email
                        </span>

                        {{ $user->email }}

                    </div>

                @endif


                @if($cv && $cv->ville)

                    <div class="contact-item">

                        <span class="contact-label">
                            Ville
                        </span>

                        {{ $cv->ville }}

                    </div>

                @endif


                {{-- =========================
                     LANGUES
                ========================== --}}
                <div class="side-title">
                    Langues
                </div>

                @forelse($langues as $langue)

                    <div class="language-item">

                        <div class="language-name">
                            {{ $langue->nom }}
                        </div>

                        <div class="language-level">
                            {{ $langue->niveau }}
                        </div>

                    </div>

                @empty

                    <div class="empty-side">
                        Aucune langue n’a encore été ajoutée.
                    </div>

                @endforelse


                {{-- =========================
                     INTÉRÊTS
                ========================== --}}
                <div class="side-title">
                    Intérêts
                </div>

                @forelse($interets as $interet)

                    <div class="interest-item">

                        <div class="interest-name">
                            {{ $interet->nom }}
                        </div>

                    </div>

                @empty

                    <div class="empty-side">
                        Aucun intérêt n’a encore été ajouté.
                    </div>

                @endforelse

            </td>


            {{-- =========================
                 COLONNE DROITE
            ========================== --}}
            <td class="content">

                {{-- NOM --}}
                <h1 class="name">
                    {{ $user->name }}
                </h1>


                {{-- PROFESSION --}}
                @if($cv && $cv->profession)

                    <div class="profession">
                        {{ $cv->profession }}
                    </div>

                @endif


                {{-- PROFIL --}}
                @if($cv && $cv->description)

                    <div class="section">

                        <div class="section-title">
                            Profil
                        </div>

                        <div class="intro">
                            {{ $cv->description }}
                        </div>

                    </div>

                @endif


                {{-- =========================
                     EXPÉRIENCES
                ========================== --}}
                <div class="section">

                    <div class="section-title">
                        Expérience
                    </div>

                    @forelse($experiences as $experience)

                        <div class="experience">

                            @if($experience->poste)

                                <div class="item-title">
                                    {{ $experience->poste }}
                                </div>

                            @endif


                            @if($experience->entreprise)

                                <div class="item-company">
                                    {{ $experience->entreprise }}
                                </div>

                            @endif


                            @if($experience->date_debut || $experience->date_fin || $experience->en_cours)

                                <div class="item-date">

                                    @if($experience->date_debut)
                                        {{ \Carbon\Carbon::parse($experience->date_debut)->format('m/Y') }}
                                    @endif

                                    @if($experience->date_debut && ($experience->date_fin || $experience->en_cours))
                                        -
                                    @endif

                                    @if($experience->en_cours)

                                        Aujourd’hui

                                    @elseif($experience->date_fin)

                                        {{ \Carbon\Carbon::parse($experience->date_fin)->format('m/Y') }}

                                    @endif

                                </div>

                            @endif


                            @if($experience->lieu)

                                <div class="item-location">
                                    {{ $experience->lieu }}
                                </div>

                            @endif


                            @if($experience->description)

                                <div class="item-description">
                                    {{ $experience->description }}
                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="empty-content">
                            Aucune expérience n’a encore été ajoutée.
                        </div>

                    @endforelse

                </div>


                {{-- =========================
                     FORMATION
                ========================== --}}
                <div class="section">

                    <div class="section-title">
                        Formation
                    </div>

                    @forelse($formations as $formation)

                        <div class="formation">

                            @if($formation->diplome)

                                <div class="item-title">
                                    {{ $formation->diplome }}
                                </div>

                            @endif


                            @if($formation->etablissement)

                                <div class="item-company">
                                    {{ $formation->etablissement }}
                                </div>

                            @endif


                            @if($formation->date_debut || $formation->date_fin || $formation->en_cours)

                                <div class="item-date">

                                    @if($formation->date_debut)
                                        {{ \Carbon\Carbon::parse($formation->date_debut)->format('Y') }}
                                    @endif

                                    @if($formation->date_debut && ($formation->date_fin || $formation->en_cours))
                                        -
                                    @endif

                                    @if($formation->en_cours)

                                        Aujourd’hui

                                    @elseif($formation->date_fin)

                                        {{ \Carbon\Carbon::parse($formation->date_fin)->format('Y') }}

                                    @endif

                                </div>

                            @endif


                            @if($formation->lieu)

                                <div class="item-location">
                                    {{ $formation->lieu }}
                                </div>

                            @endif


                            @if($formation->description)

                                <div class="item-description">
                                    {{ $formation->description }}
                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="empty-content">
                            Aucune formation n’a encore été ajoutée.
                        </div>

                    @endforelse

                </div>


                {{-- FOOTER --}}
                <div class="footer">

                    {{ $user->name }} — CV professionnel

                    @if($cv && $cv->ville)
                        — {{ $cv->ville }}
                    @endif

                    @if($cv && $cv->telephone)
                        — {{ $cv->telephone }}
                    @endif

                </div>

            </td>

        </tr>

    </table>

</div>

</body>
</html>
