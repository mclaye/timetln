<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>404 –  Page introuvable | TimePLN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #ff512f, #dd2476);
            color: #fff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            max-width: 420px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }

        h1 {
            font-size: 6rem;
            margin: 0;
        }

        h2 {
            margin: 0.5rem 0;
            font-weight: 600;
        }

        p {
            opacity: 0.95;
        }

        a {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 12px 30px;
            background: #fff;
            color: #dd2476;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        a:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>404</h1>
        <h2>Page introuvable</h2>

        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            Retour
        </a>

        <p style="margin-top:2rem; font-size:0.85rem; opacity:0.7;">
            TimePLN – Plateforme intelligente de gestion de réservations
        </p>
    </div>
</body>
</html>
