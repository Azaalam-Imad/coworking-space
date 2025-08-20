<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Réservation Annulée</title>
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
            color: #e74c3c;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        h2 {
            color: #e74c3c;
            margin-bottom: 20px;
        }
        .cancel-box {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            border-left: 4px solid #e74c3c;
            text-align: center;
        }
        .booking-summary {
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
        .info-section {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .next-steps {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 20px;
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
            background-color: #28a745;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 10px 0;
        }
        .refund-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏢 CoWorking Space</div>
            <h2>❌ Réservation Annulée</h2>
        </div>
        
        <div class="cancel-box">
            <h3 style="margin-top: 0; color: #e74c3c;">⚠️ Information Importante</h3>
            <p>Votre réservation pour l'espace <strong>{{ $booking1->space->name }}</strong> a été annulée.</p>
            <p><strong>Aucune session de travail n'a eu lieu.</strong></p>
        </div>
        
        <p>Bonjour <strong>{{ $booking1->user->name }}</strong>,</p>
        
        <p>Nous vous informons que votre réservation pour l'espace <strong style="color:#e74c3c;">{{ $booking1->space->name }}</strong> a été annulée et qu'aucune utilisation de l'espace n'a eu lieu.</p>
        
        <div class="booking-summary">
            <h3 style="color: #2c3e50; margin-top: 0;">📋 Détails de la Réservation Annulée</h3>
            
            <div class="detail-row">
                <span class="detail-label">Numéro de réservation :</span>
                <span class="detail-value">#{{ $booking1->id }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Espace concerné :</span>
                <span class="detail-value">{{ $booking1->space->name }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date prévue :</span>
                <span class="detail-value">{{ $booking1->start_time->format('d/m/Y') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Horaires prévus :</span>
                <span class="detail-value">{{ $booking1->start_time->format('H:i') }} - {{ $booking1->end_time->format('H:i') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Durée prévue :</span>
                <span class="detail-value">{{ $booking1->start_time->diffInHours($booking1->end_time) }} heure(s)</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Statut :</span>
                <span class="detail-value" style="color: #e74c3c; font-weight: bold;">❌ ANNULÉE</span>
            </div>
        </div>

        <div class="info-section">
            <h3 style="color: #0c5460; margin-top: 0;">ℹ️ Que s'est-il passé ?</h3>
            <p>Votre réservation a été annulée pour l'une des raisons suivantes :</p>
            <ul style="color: #0c5460;">
                <li>Annulation de votre part</li>
                <li>Problème technique avec l'espace</li>
                <li>Non-paiement dans les délais</li>
                <li>Circonstances exceptionnelles</li>
            </ul>
            <p><strong>Important :</strong> Aucune formation ou utilisation de l'espace n'a eu lieu.</p>
        </div>

        @if($booking1->payment_status === 'cancelled' && $booking1->total_price > 0)
        <div class="refund-info">
            <h3 style="color: #856404; margin-top: 0;">💰 Information sur le Remboursement</h3>
            <p><strong>Montant de la réservation :</strong> €{{ number_format($booking1->total_price, 2) }}</p>
            <p>Si vous avez effectué un paiement, le remboursement sera traité selon nos conditions générales.</p>
            <p>Pour toute question concernant le remboursement, contactez notre service client.</p>
        </div>
        @endif

        <div class="next-steps">
            <h3 style="color: #155724; margin-top: 0;">🚀 Prochaines Étapes</h3>
            <p>Ne vous découragez pas ! Voici ce que vous pouvez faire :</p>
            <ul style="color: #155724;">
                <li><strong>Nouvelle réservation :</strong> Choisissez un autre créneau disponible</li>
                <li><strong>Espaces alternatifs :</strong> Découvrez nos autres espaces de travail</li>
                <li><strong>Planification :</strong> Réservez plus à l'avance pour garantir la disponibilité</li>
                <li><strong>Support :</strong> Contactez-nous pour toute assistance</li>
            </ul>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="{{ route('dashboard') }}" class="button">
                    🔍 Voir les Espaces Disponibles
                </a>
            </div>
        </div>

        <div class="info-section">
            <h3 style="color: #0c5460; margin-top: 0;">📚 Conseils pour vos Futures Réservations</h3>
            <p><strong>Pour éviter les annulations :</strong></p>
            <ul style="color: #0c5460;">
                <li>Effectuez le paiement rapidement après la réservation</li>
                <li>Vérifiez vos disponibilités avant de réserver</li>
                <li>Lisez attentivement les conditions d'annulation</li>
                <li>Contactez-nous en cas de problème ou de question</li>
            </ul>
        </div>

        <p>Nous regrettons que cette réservation n'ait pas pu avoir lieu et espérons vous accueillir prochainement dans nos espaces.</p>
        
        <div class="footer">
            <p>Cordialement,<br>
            <strong>L'équipe CoWorking Space</strong></p>
            
            <p style="font-size: 12px; color: #95a5a6;">
                Pour toute question concernant cette annulation,<br>
                n'hésitez pas à nous contacter directement.
            </p>
        </div>
    </div>
</body>
</html>
