<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Paiement Confirmé</title>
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
            color: #27ae60;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        h2 {
            color: #27ae60;
            margin-bottom: 20px;
        }
        .success-box {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #27ae60;
            text-align: center;
        }
        .booking-details {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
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
        .total-paid {
            background-color: #27ae60;
            color: white;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
        }
        .qr-code {
            text-align: center;
            margin: 20px 0;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏢 CoWorking Space</div>
            <h2>Paiement Confirmé ✅</h2>
        </div>
        
        <div class="success-box">
            <h3 style="margin-top: 0; color: #27ae60;">🎉 Paiement réussi !</h3>
            <p>Votre paiement a été traité avec succès. Votre réservation est maintenant confirmée.</p>
        </div>
        
        <p>Bonjour <strong>{{ $booking->user->name }}</strong>,</p>
        
        <p>Nous vous confirmons que votre paiement pour la réservation de l'espace <strong style="color:#27ae60;">{{ $booking->space->name }}</strong> a été effectué avec succès.</p>
        
        <div class="booking-details">
            <h3 style="color: #2c3e50; margin-top: 0;">Détails de votre Réservation</h3>
            
            <div class="detail-row">
                <span class="detail-label">Numéro de réservation :</span>
                <span class="detail-value">#{{ $booking1->id }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Espace :</span>
                <span class="detail-value">{{ $booking1->space->name }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Type d'espace :</span>
                <span class="detail-value">{{ ucfirst(str_replace('-', ' ', $booking1->space->type)) }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Adresse :</span>
                <span class="detail-value">{{ $booking1->space->adress }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date et heure de début :</span>
                <span class="detail-value">{{ $booking1->start_time->format('d/m/Y à H:i') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date et heure de fin :</span>
                <span class="detail-value">{{ $booking1->end_time->format('d/m/Y à H:i') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Durée :</span>
                <span class="detail-value">{{ $booking1->start_time->diffInHours($booking->end_time) }} heure(s)</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Statut :</span>
                <span class="detail-value" style="color: #27ae60; font-weight: bold;">✅ Confirmé et Payé</span>
            </div>
        </div>
        
        <div class="total-paid">
            Montant Payé : €{{ number_format($booking1->total_price, 2) }}
        </div>
        
        <div class="qr-code">
            <h4 style="color: #2c3e50;">📱 Informations importantes</h4>
            <p>Veuillez vous présenter à l'adresse indiquée 15 minutes avant l'heure de début de votre réservation.</p>
            <p>N'oubliez pas d'apporter une pièce d'identité.</p>
        </div>
        
        <p><strong>Besoin d'aide ?</strong><br>
        Si vous avez des questions concernant votre réservation, n'hésitez pas à nous contacter.</p>
        
        <div class="footer">
            <p>Merci de votre confiance,<br>
            <strong>L'équipe CoWorking Space</strong></p>
            
            <p style="font-size: 12px; color: #95a5a6;">
                Cet email a été envoyé automatiquement, merci de ne pas y répondre directement.<br>
                Conservez cet email comme preuve de votre réservation.
            </p>
        </div>
    </div>
</body>
</html>
