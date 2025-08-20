<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rappel de Paiement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            color: #e67e22;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        h2 {
            color: #e67e22;
            margin-bottom: 20px;
        }
        .warning-box {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #e67e22;
        }
        .booking-summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
        .button {
            display: inline-block;
            background-color: #e67e22;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 15px 0;
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏢 CoWorking Space</div>
            <h2>Rappel de Paiement</h2>
        </div>
        
        <p>Bonjour <strong>{{ $booking->user->name }}</strong>,</p>
        
        <div class="warning-box">
            <strong>⚠️ Paiement en attente</strong><br>
            Nous vous rappelons que le paiement pour votre réservation est encore en attente.
        </div>
        
        <div class="booking-summary">
            <h3 style="margin-top: 0;">Résumé de la réservation</h3>
            <p><strong>Réservation #{{ $booking->id }}</strong></p>
            <p><strong>Espace :</strong> {{ $booking->space->name }}</p>
            <p><strong>Date :</strong> {{ $booking->start_time->format('d/m/Y de H:i') }} à {{ $booking->end_time->format('H:i') }}</p>
            <p><strong>Montant :</strong> €{{ number_format($booking->total_price, 2) }}</p>
        </div>
        
        <p>Pour finaliser votre réservation, veuillez procéder au paiement en cliquant sur le bouton ci-dessous :</p>
        
        <div style="text-align: center;">
            <a href="{{ route('payment.checkout', ['booking' => $booking->id]) }}" class="button">
                Payer Maintenant
            </a>
        </div>
        
        <p><strong>Important :</strong> Si le paiement n'est pas effectué dans les 24 heures, votre réservation pourra être annulée.</p>
        
        <div class="footer">
            <p>Merci de votre compréhension,<br>
            <strong>L'équipe CoWorking Space</strong></p>
        </div>
    </div>
</body>
</html>
