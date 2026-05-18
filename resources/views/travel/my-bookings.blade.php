<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Traveloka</title>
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
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            text-align: center;
        }
        .search-form {
            margin-top: 1rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .search-form input {
            padding: 0.75rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            width: 300px;
            font-family: 'Poppins', sans-serif;
        }
        .search-form button {
            padding: 0.75rem 1.5rem;
            background: #00a8ff;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }
        .booking-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f0f0f0;
        }
        .booking-code {
            font-weight: 700;
            color: #00a8ff;
        }
        .status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-pending { background: #f39c12; color: white; }
        .status-confirmed { background: #00b894; color: white; }
        .status-cancelled { background: #e74c3c; color: white; }
        .status-completed { background: #3498db; color: white; }
        .no-bookings {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 20px;
        }
        .btn-home {
            display: inline-block;
            margin-top: 2rem;
            padding: 0.75rem 1.5rem;
            background: #00a8ff;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-bookmark"></i> My Bookings</h1>
            <form method="GET" action="{{ route('my.bookings') }}" class="search-form">
                <input type="email" name="email" placeholder="Enter your email to see bookings" value="{{ request('email') }}">
                <button type="submit">Search</button>
            </form>
        </div>

        @if(request('email'))
            @if($bookings->count() > 0)
                @foreach($bookings as $booking)
                <div class="booking-card">
                    <div class="booking-header">
                        <span class="booking-code">{{ $booking->booking_code }}</span>
                        <span class="status status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                    </div>
                    <p><strong>Destination:</strong> {{ $booking->destination->name ?? $booking->package_name }}</p>
                    <p><strong>Travel Date:</strong> {{ $booking->travel_date->format('d F Y') }}</p>
                    <p><strong>Total People:</strong> {{ $booking->total_people }}</p>
                    <p><strong>Total Price:</strong> IDR {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    <p><strong>Booked on:</strong> {{ $booking->created_at->format('d F Y H:i') }}</p>
                </div>
                @endforeach
            @else
                <div class="no-bookings">
                    <i class="fas fa-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p style="margin-top: 1rem;">No bookings found for {{ request('email') }}</p>
                </div>
            @endif
        @else
            <div class="no-bookings">
                <i class="fas fa-envelope" style="font-size: 3rem; color: #ccc;"></i>
                <p style="margin-top: 1rem;">Enter your email above to view your bookings</p>
            </div>
        @endif

        <div style="text-align: center;">
            <a href="{{ route('home') }}" class="btn-home">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
    </div>
</body>
</html>