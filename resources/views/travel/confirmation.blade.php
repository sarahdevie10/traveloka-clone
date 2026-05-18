<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - Traveloka</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .success-icon {
            text-align: center;
            font-size: 4rem;
            color: #00b894;
            margin-bottom: 1rem;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .booking-code {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: #00a8ff;
            margin-bottom: 2rem;
        }
        .info-section {
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .info-title {
            font-weight: 600;
            color: #00a8ff;
            margin-bottom: 0.5rem;
        }
        .btn-home {
            display: inline-block;
            padding: 1rem 2rem;
            background: #00a8ff;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            margin-top: 1rem;
            text-align: center;
        }
        .btn-home:hover {
            background: #0097e6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Booking Confirmed!</h1>
            <div class="booking-code">
                {{ $booking->booking_code }}
            </div>
            
            <div class="info-section">
                <div class="info-title">Customer Details</div>
                <p><strong>Name:</strong> {{ $booking->customer_name }}</p>
                <p><strong>Email:</strong> {{ $booking->customer_email }}</p>
                <p><strong>Phone:</strong> {{ $booking->customer_phone }}</p>
            </div>
            
            <div class="info-section">
                <div class="info-title">Trip Details</div>
                <p><strong>Destination:</strong> {{ $booking->destination->name ?? $booking->package_name }}</p>
                <p><strong>Travel Date:</strong> {{ $booking->travel_date->format('d F Y') }}</p>
                <p><strong>Total People:</strong> {{ $booking->total_people }}</p>
                <p><strong>Total Price:</strong> IDR {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                <p><strong>Status:</strong> <span style="color: #f39c12;">{{ ucfirst($booking->status) }}</span></p>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ route('home') }}" class="btn-home">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html>