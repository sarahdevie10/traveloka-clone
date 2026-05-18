<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Traveloka - Your Trusted Travel Partner</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
            color: #333;
        }

        .navbar {
            background: white;
            padding: 1rem 5%;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo i {
            font-size: 2rem;
            color: #00a8ff;
        }

        .logo span {
            font-size: 1.5rem;
            font-weight: 800;
            color: #00a8ff;
        }

        .logo small {
            font-size: 0.7rem;
            display: block;
            color: #666;
            font-weight: normal;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #00a8ff;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 5%;
        }

        .hero {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }

        .hero h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .hero p {
            color: #666;
            margin-bottom: 2rem;
        }

        .search-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .tab {
            padding: 0.75rem 1.5rem;
            background: #f0f0f0;
            border: none;
            border-radius: 40px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .tab.active, .tab:hover {
            background: #00a8ff;
            color: white;
        }

        .search-box {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
        }

        .search-input:focus {
            outline: none;
            border-color: #00a8ff;
        }

        .search-btn {
            padding: 1rem 2rem;
            background: #00a8ff;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .search-btn:hover {
            background: #0097e6;
        }

        .categories {
            display: flex;
            gap: 2rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .category {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .category:hover {
            transform: translateY(-5px);
        }

        .category i {
            font-size: 2rem;
            color: #00a8ff;
        }

        .category span {
            font-size: 0.85rem;
            font-weight: 500;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: white;
            text-align: center;
        }

        .destinations {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-10px);
        }

        .card-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .card-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff6b6b;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-content h3 {
            font-size: 1.25rem;
            margin-bottom: 0.25rem;
        }

        .location {
            color: #666;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .rating {
            color: #ffc107;
            margin-bottom: 0.5rem;
        }

        .price {
            color: #00a8ff;
            font-weight: 700;
            font-size: 1.25rem;
            margin: 0.5rem 0;
        }

        .price small {
            font-size: 0.8rem;
            font-weight: normal;
            color: #666;
        }

        .book-btn {
            width: 100%;
            padding: 0.75rem;
            background: #00a8ff;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 1rem;
            font-family: 'Poppins', sans-serif;
        }

        .book-btn:hover {
            background: #0097e6;
        }

        .why-us {
            background: white;
            border-radius: 20px;
            padding: 3rem 2rem;
            margin-bottom: 3rem;
        }

        .why-us h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #333;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature {
            text-align: center;
            padding: 1.5rem;
        }

        .feature i {
            font-size: 3rem;
            color: #00a8ff;
            margin-bottom: 1rem;
        }

        .feature h4 {
            margin-bottom: 0.5rem;
            color: #333;
        }

        .feature p {
            color: #666;
            font-size: 0.9rem;
        }

        .special-offer {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            color: white;
            margin-bottom: 3rem;
        }

        .special-offer h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .discount {
            font-size: 3rem;
            font-weight: 800;
            margin: 1rem 0;
        }

        .offer-btn {
            padding: 1rem 2rem;
            background: white;
            color: #ee5a24;
            border: none;
            border-radius: 40px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .offer-btn:hover {
            transform: scale(1.05);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #00a8ff;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: #00a8ff;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
        }

        .alert {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 1rem 2rem;
            border-radius: 10px;
            color: white;
            font-weight: 500;
            z-index: 2000;
            animation: slideIn 0.5s ease;
        }

        .alert-success {
            background: #00b894;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .footer {
            background: #1a1a2e;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }

            .hero h1 {
                font-size: 1.5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .special-offer h2 {
                font-size: 1.5rem;
            }

            .discount {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="logo">
            <i class="fas fa-plane"></i>
            <div>
                <span>traveloka®</span>
                <small>Your Trusted Travel Partner</small>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="#hotels"><i class="fas fa-hotel"></i> Hotel</a></li>
            <li><a href="#flights"><i class="fas fa-plane"></i> Tiket Pesawat</a></li>
            <li><a href="#trains"><i class="fas fa-train"></i> Tiket Kereta Api</a></li>
            <li><a href="#buses"><i class="fas fa-bus"></i> Tiket Bus</a></li>
            <li><a href="{{ route('my.bookings') }}?email="><i class="fas fa-bookmark"></i> My Bookings</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="hero">
        <h1>Where do you want to go?</h1>
        <p>Start your dream vacation with us. We offer a wide range of services and unforgettable experiences.</p>

        <div class="search-tabs">
            <button class="tab active" onclick="setActiveTab(this)">Hotel</button>
            <button class="tab" onclick="setActiveTab(this)">Tiket Pesawat</button>
            <button class="tab" onclick="setActiveTab(this)">Tiket Kereta Api</button>
            <button class="tab" onclick="setActiveTab(this)">Tiket Bus</button>
        </div>

        <div class="search-box">
            <input type="text" class="search-input" placeholder="Where are you going?" id="searchInput">
            <button class="search-btn" onclick="searchDestinations()">
                <i class="fas fa-search"></i> Search
            </button>
        </div>

        <div class="categories">
            <div class="category" onclick="filterCategory('vacation')">
                <i class="fas fa-umbrella-beach"></i>
                <span>Vacation Packages</span>
            </div>
            <div class="category" onclick="filterCategory('hotels')">
                <i class="fas fa-hotel"></i>
                <span>Hotels</span>
            </div>
            <div class="category" onclick="filterCategory('airports')">
                <i class="fas fa-plane-departure"></i>
                <span>Airports</span>
            </div>
            <div class="category" onclick="filterCategory('flights')">
                <i class="fas fa-plane"></i>
                <span>Flights</span>
            </div>
            <div class="category" onclick="filterCategory('insurance')">
                <i class="fas fa-shield-alt"></i>
                <span>Travel Insurance</span>
            </div>
        </div>
    </div>

    <h2 class="section-title">EXPLORE THE WORLD</h2>
    <p style="text-align: center; color: white; margin-bottom: 2rem;">Discover amazing places around the world with comfort and unforgettable experiences.</p>

    <div class="destinations" id="destinationsContainer">
        @foreach($destinations as $dest)
        <div class="card" data-destination-id="{{ $dest->id }}">
            <div class="card-image" style="background-image: url('{{ $dest->image_url }}');">
                @if($dest->is_popular)
                <div class="card-badge">🔥 Popular</div>
                @endif
            </div>
            <div class="card-content">
                <h3>{{ $dest->name }}</h3>
                <div class="location">
                    <i class="fas fa-map-marker-alt"></i> {{ $dest->city }}, {{ $dest->country }}
                </div>
                <div class="rating">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $dest->rating)
                            <i class="fas fa-star"></i>
                        @else
                            <i class="far fa-star"></i>
                        @endif
                    @endfor
                </div>
                <div class="price">
                    Start From<br>
                    {{ $dest->formatted_price }}
                </div>
                <button class="book-btn" onclick="openBookingModal({{ $dest->id }}, '{{ addslashes($dest->name) }}', {{ $dest->price }})">
                    <i class="fas fa-suitcase"></i> Book Now
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <div class="why-us">
        <h2>WHY CHOOSE US?</h2>
        <div class="features">
            <div class="feature">
                <i class="fas fa-headset"></i>
                <h4>24/7 Customer Support</h4>
                <p>Our expert team is always ready to help you with any questions or concerns.</p>
            </div>
            <div class="feature">
                <i class="fas fa-bolt"></i>
                <h4>Easy & Fast Booking</h4>
                <p>Book your trip with confidence and peace of mind.</p>
            </div>
            <div class="feature">
                <i class="fas fa-tag"></i>
                <h4>Best Price Guarantee</h4>
                <p>We offer the best prices in the industry.</p>
            </div>
            <div class="feature">
                <i class="fas fa-handshake"></i>
                <h4>Trusted Travel Partner</h4>
                <p>We are a trusted travel partner for many years.</p>
            </div>
        </div>
    </div>

    <div class="special-offer">
        <h2>Special Offer</h2>
        <div class="discount">Get 30% Discount</div>
        <p>For Summer Vacation</p>
        <button class="offer-btn" onclick="openPackageModal()">
            <i class="fas fa-gift"></i> Book Now
        </button>
    </div>
</div>

<!-- Booking Modal -->
<div id="bookingModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Book Your Trip</h2>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <form id="bookingForm" method="POST" action="{{ route('book.now') }}">
            @csrf
            <input type="hidden" name="destination_id" id="destinationId">
            <input type="hidden" name="package_name" id="packageName">
            
            <div class="form-group">
                <label>Destination</label>
                <input type="text" id="destinationNameDisplay" readonly style="background: #f5f5f5;">
            </div>
            
            <div class="form-group">
                <label>Price per person</label>
                <input type="text" id="priceDisplay" readonly style="background: #f5f5f5;">
            </div>
            
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="customer_name" required placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="customer_email" required placeholder="your@email.com">
            </div>
            
            <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" name="customer_phone" required placeholder="+62 xxx xxx xxx">
            </div>
            
            <div class="form-group">
                <label>Number of People *</label>
                <input type="number" name="total_people" id="totalPeople" required min="1" max="20" value="1" onchange="updateTotalPrice()">
            </div>
            
            <div class="form-group">
                <label>Travel Date *</label>
                <input type="date" name="travel_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
            </div>
            
            <div class="form-group">
                <label>Notes (Optional)</label>
                <textarea name="notes" rows="3" placeholder="Special requests..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Total Price</label>
                <input type="text" id="totalPriceDisplay" readonly style="background: #f5f5f5; font-weight: bold; color: #00a8ff;">
            </div>
            
            <button type="submit" class="submit-btn">Confirm Booking</button>
        </form>
    </div>
</div>

<footer class="footer">
    <p>&copy; 2024 traveloka® - Your Trusted Travel Partner. All rights reserved.</p>
</footer>

@if(session('success'))
<div class="alert alert-success" id="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
<script>
    setTimeout(() => {
        const alert = document.getElementById('alert');
        if(alert) alert.remove();
    }, 3000);
</script>
@endif

<script>
    let currentPrice = 0;
    let currentDestinationId = null;

    function openBookingModal(destinationId, destinationName, price) {
        currentDestinationId = destinationId;
        currentPrice = price;
        document.getElementById('destinationId').value = destinationId;
        document.getElementById('packageName').value = '';
        document.getElementById('destinationNameDisplay').value = destinationName;
        document.getElementById('priceDisplay').value = 'IDR ' + price.toLocaleString('id-ID');
        document.getElementById('totalPeople').value = 1;
        updateTotalPrice();
        document.getElementById('bookingModal').classList.add('active');
    }

    function openPackageModal() {
        currentDestinationId = null;
        currentPrice = 2000000; // Package price
        document.getElementById('destinationId').value = '';
        document.getElementById('packageName').value = 'Summer Vacation Package';
        document.getElementById('destinationNameDisplay').value = 'Summer Vacation Package (30% OFF)';
        document.getElementById('priceDisplay').value = 'IDR 2,000,000 (Special Package)';
        document.getElementById('totalPeople').value = 1;
        updateTotalPrice();
        document.getElementById('bookingModal').classList.add('active');
    }

    function updateTotalPrice() {
        const people = parseInt(document.getElementById('totalPeople').value) || 1;
        let total = currentPrice * people;
        
        if (document.getElementById('packageName').value === 'Summer Vacation Package') {
            total = total * 0.7; // Apply 30% discount
        }
        
        document.getElementById('totalPriceDisplay').value = 'IDR ' + Math.floor(total).toLocaleString('id-ID');
    }

    function closeModal() {
        document.getElementById('bookingModal').classList.remove('active');
    }

    function setActiveTab(btn) {
        document.querySelectorAll('.tab').forEach(tab => {
            tab.classList.remove('active');
        });
        btn.classList.add('active');
        showNotification('Filter changed to: ' + btn.innerText);
    }

    function searchDestinations() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.card');
        let found = 0;
        
        cards.forEach(card => {
            const title = card.querySelector('h3').innerText.toLowerCase();
            const location = card.querySelector('.location').innerText.toLowerCase();
            if(title.includes(query) || location.includes(query) || query === '') {
                card.style.display = 'block';
                found++;
            } else {
                card.style.display = 'none';
            }
        });

        if(query) {
            showNotification(`Found ${found} destinations matching "${query}"`);
        }
    }

    function filterCategory(category) {
        let message = '';
        switch(category) {
            case 'vacation': message = 'Showing Vacation Packages'; break;
            case 'hotels': message = 'Showing Hotels'; break;
            case 'airports': message = 'Showing Airports'; break;
            case 'flights': message = 'Showing Flights'; break;
            case 'insurance': message = 'Showing Travel Insurance'; break;
        }
        showNotification(message);
        
        document.querySelectorAll('.card').forEach(card => {
            card.style.display = 'block';
        });
    }

    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'alert alert-success';
        notification.innerHTML = '<i class="fas fa-info-circle"></i> ' + message;
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 2000);
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('bookingModal');
        if (event.target === modal) {
            closeModal();
        }
    }

    // Animate cards on load
    document.addEventListener('DOMContentLoaded', () => {
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });

    // Enter key search
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchDestinations();
        }
    });
</script>
</body>
</html>