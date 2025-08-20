<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        
        <h2 style="color: #2c3e50;">Reservation Confirmation</h2>
        
        <p>Dear <strong>{{ $reservation->user->name }}</strong>,</p>
        <p>Thank you for your reservation!</p>
        
        <p>You have successfully reserved the space: 
            <strong style="color:#e67e22;">{{ $reservation->space->name }}</strong>.
        </p>
        
        <h3 style="color: #2c3e50;">Reservation Details:</h3>
        <ul>
            <li><strong>Reservation ID:</strong> {{ $reservation->id }}</li>
            <li><strong>Space Name:</strong> {{ $reservation->space->name }}</li>
            <li><strong>Status:</strong> {{ ucfirst($reservation->status) }}</li>
            <li><strong>Reservation Date:</strong> {{ $reservation->created_at->format('Y-m-d H:i:s') }}</li>
        </ul>
        
        <p>If you have any questions, feel free to contact us.</p>
        <p style="margin-top: 30px;">Best regards,<br>
        <strong>Your Reservation Team</strong></p>
    </div>
</body>
</html>
