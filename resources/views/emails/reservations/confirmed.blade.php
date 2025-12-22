?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Confirmed</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #10b981; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f0fdf4; padding: 30px; border-radius: 0 0 8px 8px; }
        .success-icon { font-size: 48px; text-align: center; margin: 20px 0; }
        .detail-box { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border: 2px solid #10b981; }
        .cta-button { display: inline-block; background: #10b981; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; margin: 10px 5px; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✓ Reservation Confirmed!</h1>
        </div>

        <div class="content">
            <div class="success-icon">🎉</div>

            <p style="text-align: center; font-size: 18px; font-weight: bold; color: #10b981;">
                Your reservation has been confirmed!
            </p>

            <p>Hello {{ $reservation->user->name }},</p>

            <p>Great news! Your reservation for <strong>{{ $reservation->resource->name }}</strong> has been confirmed.</p>

            <div class="detail-box">
                <h3 style="margin-top: 0; color: #10b981;">📅 Reservation Details</h3>
                <p><strong>Resource:</strong> {{ $reservation->resource->name }}</p>
                <p><strong>Location:</strong> {{ $reservation->resource->location }}</p>
                <p><strong>Date:</strong> {{ $reservation->start_at->format('l, F d, Y') }}</p>
                <p><strong>Time:</strong> {{ $reservation->start_at->format('H:i') }} - {{ $reservation->end_at->format('H:i') }}</p>
            </div>

            <p style="text-align: center;">
                <a href="{{ url('/reservations/' . $reservation->id) }}" class="cta-button">View Reservation</a>
                <a href="{{ url('/reservations/' . $reservation->id . '/ical') }}" class="cta-button" style="background: #3b82f6;">📥 Add to Calendar</a>
            </p>

            <p style="background: #dbeafe; padding: 15px; border-radius: 6px; border-left: 4px solid #3b82f6;">
                <strong>📎 Calendar Event Attached</strong><br>
                We've attached a calendar file (.ics) to this email. Simply open it to add this reservation to your calendar!
            </p>

            <p>We look forward to seeing you!</p>

            <p>Best regards,<br>The Reservation Team</p>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} Your Company. All rights reserved.</p>
            <p>If you need to cancel or modify your reservation, please <a href="{{ url('/contact') }}">contact us</a>.</p>
        </div>
    </div>
</body>
</html>
