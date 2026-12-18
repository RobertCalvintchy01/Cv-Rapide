<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Messages — Administration</title>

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
        }

        .header {
            background: #111827;
            color: white;
            padding: 25px 40px;
        }

        .header-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .header h1 {
            color: #d6a85f;
            font-size: 26px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .back-link,
        .password-link,
        .logout-button {
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border: 1px solid #d6a85f;
            border-radius: 6px;
            transition: 0.3s;
            font-size: 14px;
            cursor: pointer;
        }

        .back-link:hover,
        .password-link:hover {
            background: #d6a85f;
            color: #111827;
        }

        .logout-button {
            background: transparent;
        }

        .logout-button:hover {
            background: #b91c1c;
            border-color: #b91c1c;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h2 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #6b7280;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 15px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .messages {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .message-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .message-card.unread {
            border-left: 5px solid #d6a85f;
        }

        .message-card.read {
            border-left: 5px solid #d1d5db;
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .message-author h3 {
            font-size: 20px;
            margin-bottom: 6px;
        }

        .message-author a {
            color: #a87532;
            text-decoration: none;
        }

        .message-phone {
            margin-top: 7px;
            color: #6b7280;
            font-size: 14px;
        }

        .message-phone a {
            color: #6b7280;
            text-decoration: none;
        }

        .message-phone a:hover {
            color: #a87532;
        }

        .message-date {
            color: #6b7280;
            font-size: 14px;
            white-space: nowrap;
        }

        .message-status {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-unread {
            background: #fef3c7;
            color: #92400e;
        }

        .status-read {
            background: #e5e7eb;
            color: #374151;
        }

        .message-content {
            color: #374151;
            line-height: 1.7;
            white-space: pre-line;
            margin-bottom: 20px;
        }

        .message-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .read-form {
            margin: 0;
        }

        .read-button {
            background: #d6a85f;
            color: #111827;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .read-button:hover {
            background: #b89045;
        }

        .delete-form {
            margin: 0;
        }

        .delete-button {
            background: #b91c1c;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .delete-button:hover {
            background: #991b1b;
        }

        .empty {
            background: white;
            padding: 50px 30px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty h3 {
            margin-bottom: 8px;
        }

        .empty p {
            color: #6b7280;
        }

        @media (max-width: 700px) {
            .header {
                padding: 20px;
            }

            .header-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-actions {
                width: 100%;
                flex-wrap: wrap;
            }

            .message-header {
                flex-direction: column;
            }

            .message-date {
                white-space: normal;
            }

            .message-actions {
                justify-content: flex-start;
            }
        }
    </style>
</head>

<body>

<header class="header">

    <div class="header-container">

        <h1>Administration — Messages</h1>

        <div class="header-actions">

            <a href="{{ url('/') }}" class="back-link">
                ← Retour au CV
            </a>

            <a
                href="{{ route('admin.change-password') }}"
                class="password-link"
            >
                🔑 Changer le mot de passe
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">

                @csrf

                <button type="submit" class="logout-button">
                    🚪 Déconnexion
                </button>

            </form>

        </div>

    </div>

</header>


<main class="container">

    <div class="page-title">

        <h2>Messages reçus</h2>

        <p>
            Consultez les messages envoyés depuis votre formulaire de contact.
        </p>

    </div>


    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif


    @if($messages->count() > 0)

        <div class="messages">

            @foreach($messages as $message)

                <div class="message-card {{ $message->lu ? 'read' : 'unread' }}">

                    <div class="message-header">

                        <div class="message-author">

                            <h3>
                                {{ $message->nom }}
                            </h3>

                            <a href="mailto:{{ $message->email }}">
                                {{ $message->email }}
                            </a>

                            <div class="message-phone">

                                📱

                                <a href="tel:{{ $message->telephone }}">
                                    {{ $message->telephone }}
                                </a>

                            </div>

                            @if($message->lu)

                                <span class="message-status status-read">
                                    ✓ Message lu
                                </span>

                            @else

                                <span class="message-status status-unread">
                                    ● Nouveau message
                                </span>

                            @endif

                        </div>

                        <div class="message-date">

                            {{ $message->created_at->format('d/m/Y à H:i') }}

                        </div>

                    </div>


                    <div class="message-content">

                        {{ $message->message }}

                    </div>


                    <div class="message-actions">

                        @if(!$message->lu)

                            <form
                                action="{{ route('messages.read', $message) }}"
                                method="POST"
                                class="read-form"
                            >

                                @csrf

                                <button type="submit" class="read-button">
                                    ✓ Marquer comme lu
                                </button>

                            </form>

                        @endif


                        <form
                            action="{{ route('messages.destroy', $message) }}"
                            method="POST"
                            class="delete-form"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce message ?');"
                        >

                            @csrf

                            @method('DELETE')

                            <button type="submit" class="delete-button">
                                🗑️ Supprimer
                            </button>

                        </form>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">

            <div class="empty-icon">
                📭
            </div>

            <h3>Aucun message</h3>

            <p>
                Vous n'avez encore reçu aucun message depuis votre formulaire de contact.
            </p>

        </div>

    @endif

</main>

</body>

</html>