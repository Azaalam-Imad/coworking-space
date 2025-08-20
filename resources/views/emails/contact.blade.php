<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Nouveau Message de Contact</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 600px;
      margin: auto;
      background: #ffffff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.08);
      overflow: hidden;
    }
    .header {
      background: #f59e0b;
      color: white;
      text-align: center;
      padding: 25px 15px;
    }
    .header h2 {
      margin: 0;
      font-size: 22px;
    }
    .content {
      padding: 25px 30px;
    }
    .detail-row {
      margin-bottom: 15px;
    }
    .label {
      font-weight: bold;
      color: #2c3e50;
    }
    .value {
      color: #34495e;
    }
    .message-box {
      background: #f8f9fa;
      border-left: 4px solid #f59e0b;
      padding: 15px;
      margin: 20px 0;
      border-radius: 6px;
      font-style: italic;
      color: #555;
    }
    .footer {
      background: #fafafa;
      text-align: center;
      font-size: 13px;
      color: #7f8c8d;
      padding: 15px;
    }
  </style>
</head>
<body>
  <div class="container">
    
    <!-- Header -->
    <div class="header">
      <h2>📩 Nouveau Message de Contact</h2>
    </div>
    
    <!-- Content -->
    <div class="content">
      
      <div class="detail-row">
        <span class="label">Nom :</span>
        <span class="value">{{ $data['name'] }}</span>
      </div>
      
      <div class="detail-row">
        <span class="label">Email :</span>
        <span class="value">{{ $data['email'] }}</span>
      </div>
      
      <h3 style="color:#2c3e50; margin-top:25px;">Message :</h3>
      <div class="message-box">
        {{ $data['message'] }}
      </div>
      
      <p style="color:#555; font-size:14px;">
        👉 Merci de répondre directement à <strong>{{ $data['email'] }}</strong> si nécessaire.
      </p>
      
    </div>
    
    <!-- Footer -->
    <div class="footer">
      <p>© {{ date('Y') }} CoWorking Space - Tous droits réservés.</p>
    </div>
    
  </div>
</body>
</html>
