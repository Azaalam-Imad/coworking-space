<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Réservation Terminée avec Succès</title>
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
        .formation-section {
            background-color: #e8f5e8;
            border: 2px solid #27ae60;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }
        .formation-title {
            color: #27ae60;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }
        .formation-item {
            background-color: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 6px;
            border-left: 4px solid #27ae60;
        }
        .formation-item h4 {
            color: #27ae60;
            margin: 0 0 8px 0;
            font-size: 16px;
        }
        .formation-item p {
            margin: 5px 0;
            color: #2c3e50;
            font-size: 14px;
        }
        .tips-section {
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
        .rating-section {
            background-color: #f0f8ff;
            border: 1px solid #87ceeb;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
            text-align: center;
        }
        .stars {
            font-size: 24px;
            color: #ffd700;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏢 CoWorking Space</div>
            <h2>🎉 Réservation Terminée avec Succès !</h2>
        </div>
        
        <div class="success-box">
            <h3 style="margin-top: 0; color: #27ae60;">✅ Félicitations !</h3>
            <p>Votre réservation s'est déroulée parfaitement. Nous espérons que vous avez passé un excellent moment dans notre espace.</p>
        </div>
        
        <p>Bonjour <strong>{{ $booking1->user->name }}</strong>,</p>
        
        <p>Nous vous confirmons que votre réservation pour l'espace <strong style="color:#27ae60;">{{ $booking1->space->name }}</strong> s'est terminée avec succès.</p>
        
        <div class="booking-summary">
            <h3 style="color: #2c3e50; margin-top: 0;">📋 Résumé de votre Réservation</h3>
            
            <div class="detail-row">
                <span class="detail-label">Numéro de réservation :</span>
                <span class="detail-value">#{{ $booking1->id }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Espace utilisé :</span>
                <span class="detail-value">{{ $booking1->space->name }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Date :</span>
                <span class="detail-value">{{ $booking1->start_time->format('d/m/Y') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Horaires :</span>
                <span class="detail-value">{{ $booking1->start_time->format('H:i') }} - {{ $booking1->end_time->format('H:i') }}</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Durée totale :</span>
                <span class="detail-value">{{ $booking1->start_time->diffInHours($booking1->end_time) }} heure(s)</span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Montant payé :</span>
                <span class="detail-value">€{{ number_format($booking1->total_price, 2) }}</span>
            </div>
        </div>

        <!-- Section Formation Complète -->
        <div class="formation-section">
            <div class="formation-title">🎓 Guide Complet de votre Réservation</div>
            
            <div class="formation-item">
                <h4>📍 Informations sur l'Espace</h4>
                <p><strong>Type :</strong> {{ ucfirst(str_replace('-', ' ', $booking1->space->type)) }}</p>
                <p><strong>Capacité :</strong> {{ $booking1->space->capacity }} personnes</p>
                <p><strong>Adresse :</strong> {{ $booking1->space->adress }}</p>
                <p><strong>Description :</strong> {{ $booking1->space->description }}</p>
            </div>

            <div class="formation-item">
                <h4>💡 Ce que vous avez appris</h4>
                <p>✅ Comment réserver efficacement un espace de coworking</p>
                <p>✅ Gestion optimale du temps et de l'espace de travail</p>
                <p>✅ Utilisation des équipements mis à disposition</p>
                <p>✅ Respect des règles de coworking et de collaboration</p>
            </div>

            <div class="formation-item">
                <h4>🏆 Compétences Développées</h4>
                <p>🔸 <strong>Organisation :</strong> Planification et gestion du temps</p>
                <p>🔸 <strong>Adaptabilité :</strong> Travail dans un nouvel environnement</p>
                <p>🔸 <strong>Networking :</strong> Interaction avec d'autres professionnels</p>
                <p>🔸 <strong>Productivité :</strong> Optimisation de votre temps de travail</p>
            </div>

            <div class="formation-item">
                <h4>📈 Statistiques de votre Session</h4>
                <p>⏱️ <strong>Temps d'utilisation :</strong> {{ $booking1->start_time->diffInHours($booking1->end_time) }} heures productives</p>
                <p>💰 <strong>Investissement :</strong> €{{ number_format($booking1->total_price, 2) }} pour votre développement professionnel</p>
                <p>📅 <strong>Date de réalisation :</strong> {{ $booking1->start_time->format('d/m/Y') }}</p>
                <p>🎯 <strong>Objectif :</strong> Réservation terminée avec succès !</p>
            </div>
        </div>

        <div class="tips-section">
            <h3 style="color: #856404; margin-top: 0;">💡 Conseils pour vos Prochaines Réservations</h3>
            <ul style="color: #856404; margin: 10px 0;">
                <li>Réservez à l'avance pour garantir la disponibilité</li>
                <li>Arrivez 10 minutes avant l'heure pour vous installer</li>
                <li>N'hésitez pas à utiliser tous les équipements disponibles</li>
                <li>Respectez les horaires pour les autres utilisateurs</li>
            </ul>
        </div>

        <!-- Section Évaluation -->
        <div class="rating-section">
            <h3 style="color: #4682b4; margin-top: 0;">⭐ Évaluez votre Expérience</h3>
            <p>Comment s'est passée votre session dans notre espace ?</p>
            <div class="stars">⭐⭐⭐⭐⭐</div>
            <p style="font-size: 14px; color: #666;">
                Votre avis nous aide à améliorer nos services.<br>
                Contactez-nous pour partager votre retour d'expérience.
            </p>
        </div>

        <p><strong>Merci de votre confiance !</strong><br>
        Nous espérons vous revoir bientôt dans nos espaces.</p>
        
        <div class="footer">
            <p>Cordialement,<br>
            <strong>L'équipe CoWorking Space</strong></p>
            
            <p style="font-size: 12px; color: #95a5a6;">
                Cet email confirme la réalisation complète de votre réservation.<br>
                Conservez-le comme justificatif de votre session de travail.
            </p>
        </div>
    </div>
</body>
</html>
