<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirmation de Réservation</title>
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
            color: #f59e0b;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .booking-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #f59e0b;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
        }
        .detail-label {
            font-weight: bold;
            color: #2c3e50;
        }
        .detail-value {
            color: #34495e;
        }
        .total-price {
            background-color: #f59e0b;
            color: white;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
        }
        .payment-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background-color: #f59e0b;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏢 CoWorking Space</div>
            <h2>Confirmation de Réservation</h2>
        </div>
        <p>Bonjour <strong>{{ $booking->user->name }}</strong>,</p>
        
        <p>Nous vous confirmons votre réservation pour l'espace <strong style="color:#f59e0b;">{{ $booking->space->name }}</strong>.</p>
        
        <div class="booking-details">
            <h3 style="color: #2c3e50; margin-top: 0;">Détails de la Réservation</h3>
            
            <div class="detail-row">
                <span class="detail-label">Numéro de réservation :</span>
                <span class="detail-value">#{{ $booking->id }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Espace :</span>
                <span class="detail-value">{{ $booking->space->name }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Type d'espace :</span>
                <span class="detail-value">{{ ucfirst(str_replace('-', ' ', $booking->space->type)) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Capacité :</span>
                <span class="detail-value">{{ $booking->space->capacity }} personnes</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Adresse :</span>
                <span class="detail-value">{{ $booking->space->adress }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date et heure de début :</span>
                <span class="detail-value">{{ $booking->start_time->format('d/m/Y à H:i') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date et heure de fin :</span>
                <span class="detail-value">{{ $booking->end_time->format('d/m/Y à H:i') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Durée :</span>
                <span class="detail-value">{{ $booking->start_time->diffInHours($booking->end_time) }} heure(s)</span>
            </div>
            
            
        </div>
        
        <div class="total-price">
            Prix Total : €{{ number_format($booking->total_price, 2) }}
        </div>
        

        
        <p>Si vous avez des questions concernant votre réservation, n'hésitez pas à nous contacter.</p>
        
        <div class="footer">
            <p>Merci de votre confiance,<br>
            <strong>L'équipe CoWorking Space</strong></p>
            
            <p style="font-size: 12px; color: #95a5a6;">
                Cet email a été envoyé automatiquement, merci de ne pas y répondre directement.
            </p>
        </div>
    </div>
</body>
</html>
