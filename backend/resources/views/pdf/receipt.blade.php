<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Paiement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff8f0;
            padding: 40px;
            color: #333;
        }

        .receipt {
            max-width: 600px;
            margin: auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(255, 165, 0, 0.2);
            padding: 30px;
            text-align: center;
        }

        .logo img {
            width: 120px;
            margin-bottom: 20px;
        }

        h1 {
            color: orange;
            margin-bottom: 30px;
        }

        p {
            font-size: 16px;
            margin: 10px 0;
        }

        strong {
            color: #444;
        }

        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="logo">
            <img src="{{ public_path('images/logo.png') }}" alt="Logo">
        </div>

        <h1>Reçu de Paiement</h1>

        <p><strong>ID Paiement :</strong> {{ $paiement->idPaiement }}</p>
        <p><strong>Montant :</strong> {{ $paiement->montant }} $</p>
        <p><strong>Statut :</strong> {{ $paiement->status }}</p>
        <p><strong>Date :</strong> {{ $paiement->dateDernierPaiement }}</p>
        <p><strong>Méthode :</strong> {{ $paiement->moyenPaiement }}</p>

        <div class="footer">
            Merci pour votre paiement.
        </div>
    </div>
</body>
</html>