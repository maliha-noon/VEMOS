<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vemos - Premium Car Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0a;
            --surface: #121212;
            --card: #18181b;
            --accent: #4169E1;
            --accent-hover: #3154c1;
            --text: #ffffff;
            --text-muted: #9ca3af;
            --border: #27272a;
            --glass: rgba(24, 24, 27, 0.8);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* Navbar */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 1.5rem 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to bottom, var(--bg), transparent);
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .btn-primary {
            background-color: var(--accent);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(65, 105, 225, 0.4);
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 10%;
            background: radial-gradient(circle at center, #1a1a2e 0%, var(--bg) 70%);
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero p {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 600px;
            margin-bottom: 2rem;
            opacity: 0;
            transform: translateY(30px);
        }

        .hero.animate h1, .hero.animate p {
            opacity: 1;
            transform: translateY(0);
            transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        /* Vehicle Grid */
        .section {
            padding: 5rem 10%;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
        }

        .carousel-container {
            overflow: hidden;
            width: 100%;
            position: relative;
            padding: 2rem 0;
        }

        .carousel-track {
            display: flex;
            gap: 2.5rem;
            width: max-content;
            animation: scroll 40s linear infinite;
        }

        .carousel-track:hover {
            animation-play-state: paused;
        }

        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .car-card {
            background-color: var(--card);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            cursor: pointer;
            position: relative;
            transform-style: preserve-3d;
            perspective: 1000px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.5), inset 0 0 0 1px rgba(255,255,255,0.05);
            width: 350px;
            flex-shrink: 0;
        }

        .car-card:hover {
            transform: translateY(-15px) rotateX(5deg) rotateY(-5deg);
            border-color: var(--accent);
            box-shadow: -20px 20px 40px rgba(0,0,0,0.8), 0 0 40px rgba(65, 105, 225, 0.3);
            z-index: 2;
        }

        .car-image {
            width: 100%;
            height: 240px;
            overflow: hidden;
            background: #000;
            position: relative;
        }

        .car-image::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.4), transparent);
            pointer-events: none;
        }

        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.6s cubic-bezier(0.2, 0.8, 0.2, 1);
            filter: brightness(0.9) contrast(1.1);
        }

        .car-card:hover .car-image img {
            transform: scale(1.1);
            filter: brightness(1.1) contrast(1.2);
        }

        .car-info {
            padding: 1.5rem;
        }

        .car-type {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--accent);
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .car-title {
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }

        .car-stats {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .car-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .price span {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        /* Modal */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 2000;
            display: none;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: var(--surface);
            width: 90%;
            max-width: 1000px;
            border-radius: 20px;
            padding: 3rem;
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 3rem;
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2rem;
            cursor: pointer;
            color: var(--text-muted);
        }

        .booking-form {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .form-group input {
            background-color: var(--bg);
            border: 1px solid var(--border);
            padding: 0.8rem;
            border-radius: 8px;
            color: white;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--accent);
        }

        /* Loading */
        .loader {
            width: 40px;
            height: 40px;
            border: 4px solid var(--border);
            border-top: 4px solid var(--accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .modal-content {
                grid-template-columns: 1fr;
                padding: 1.5rem;
                overflow-y: auto;
                max-height: 90vh;
            }
            .hero h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">VEMOS</div>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/booking">Booking</a>
            <span id="auth-links">
                <a href="/login" style="margin-right: 1.5rem;">Login</a>
                <a href="/register">Register</a>
            </span>
            <span id="user-links" style="display: none;">
                <a href="/dashboard">Dashboard</a>
                <a onclick="localStorage.removeItem('user'); window.location.href='/'" style="cursor: pointer; margin-left: 1.5rem;">Logout</a>
            </span>
        </div>
        <button id="cta-btn" class="btn-primary" onclick="window.location.href='/booking'">Book Now</button>
    </nav>

    <section class="hero" id="home">
        <h1>Experience Luxury <br> On Demand.</h1>
        <p>Premium car bookings platform. Rent the world's finest vehicles with a single click. Connected via high-performance APIs.</p>
        <button class="btn-primary" onclick="document.getElementById('featured').scrollIntoView()">Explore Booking</button>
    </section>

    <section class="section" id="featured">
        <div class="section-header">
            <div>
                <p style="color: var(--accent); font-weight: 600; margin-bottom: 0.5rem;">OUR BOOKING</p>
                <h2>Featured Vehicles</h2>
            </div>
            <a href="/booking" style="color: var(--text-muted); text-decoration: none;">View All &rarr;</a>
        </div>
        <div class="carousel-container">
            <div id="car-grid" class="carousel-track">
                <!-- Cars will be loaded here via API -->
                <div class="loader-container" style="width: 100vw; display: flex; justify-content: center; padding: 2rem;">
                    <div class="loader"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Modal -->
    <div id="booking-modal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div class="car-preview">
                <img id="modal-img" src="" alt="" style="width: 100%; border-radius: 12px; margin-bottom: 1.5rem;">
                <h2 id="modal-title"></h2>
                <p id="modal-desc" style="color: var(--text-muted); margin-top: 1rem; line-height: 1.6;"></p>
                <div id="modal-stats" style="display: flex; gap: 2rem; margin-top: 2rem;">
                    <!-- Stats go here -->
                </div>
            </div>
            <div>
                <h3 style="margin-bottom: 1.5rem;">Complete Booking</h3>
                <form id="booking-form" class="booking-form">
                    <input type="hidden" id="car-id">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" id="user_name" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" id="user_email" required placeholder="john@example.com">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Arrival Date</label>
                        <input type="date" id="start_date" required>
                        <input type="hidden" id="end_date">
                    </div>
                    
                    <h4 style="margin-top: 0.5rem; color: var(--accent); border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">Payment Details (Credit/Debit)</h4>
                    <div class="form-group">
                        <label>Card Number</label>
                        <input type="text" id="card_number" required placeholder="0000 0000 0000 0000">
                        <input type="hidden" id="expiry" value="00/00">
                        <input type="hidden" id="cvv" value="000">
                    </div>

                    <div id="price-summary" style="padding: 1rem; background: var(--bg); border-radius: 8px; font-size: 0.9rem; margin-top: 0.5rem;">
                        Total Price: <span id="total-val" class="price" style="font-size: 1.2rem; color: var(--accent);">$0</span>
                    </div>
                    <button type="submit" class="btn-primary" style="margin-top: 1rem;">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Check Auth State
        const user = JSON.parse(localStorage.getItem('user'));
        if (user) {
            document.getElementById('user-links').style.display = 'inline';
            document.getElementById('cta-btn').innerText = 'Go to Dashboard';
            document.getElementById('cta-btn').onclick = () => window.location.href = '/dashboard';
        }

        // Animate hero
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                document.querySelector('.hero').classList.add('animate');
            }, 100);
            fetchCars();
        });

        async function fetchCars() {
            try {
                const response = await fetch('/api/cars?all=1');
                const paged = await response.json();
                const cars = paged.data || paged; // handle both paginated and flat response
                
                const grid = document.getElementById('car-grid');
                let cardsHtml = '';
                
                cars.forEach(car => {
                    cardsHtml += `
                        <div class="car-card" onclick="openModal(${car.id})">
                            <div class="car-image">
                                <img src="${car.image}" alt="${car.name}">
                            </div>
                            <div class="car-info">
                                <div class="car-type">${car.type}</div>
                                <h3 class="car-title">${car.name}</h3>
                                <div class="car-stats" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <span>${car.speed}</span> | 
                                    <span>${car.transmission}</span> | 
                                    <span>${car.seats} Seats</span> | 
                                    <span style="color: #22c55e;"><strong>${car.stock} in Stock</strong></span>
                                </div>
                                <div class="car-price">
                                    <div class="price">$${Math.round(car.price_per_day)}<span>/day</span></div>
                                    <button class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem;">Book Now</button>
                                </div>
                            </div>
                        </div>
                    `;
                });

                // Duplicate for seamless infinite marquee scroll
                grid.innerHTML = cardsHtml + cardsHtml;

            } catch (error) {
                console.error('Error fetching cars:', error);
            }
        }

        let currentCar = null;

        async function openModal(id) {
            const response = await fetch(`/api/cars/${id}`);
            currentCar = await response.json();

            document.getElementById('modal-img').src = currentCar.image;
            document.getElementById('modal-title').innerText = currentCar.name;
            document.getElementById('modal-desc').innerText = currentCar.description;
            document.getElementById('car-id').value = currentCar.id;
            document.getElementById('total-val').innerText = `$${Math.round(currentCar.price_per_day)}`;
            
            document.getElementById('booking-modal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('booking-modal').style.display = 'none';
        }

        // Handle date changes for price calculation
        document.getElementById('start_date').addEventListener('change', updatePrice);
        document.getElementById('end_date').addEventListener('change', updatePrice);

        function updatePrice() {
            if (currentCar) {
                document.getElementById('total-val').innerText = `$${Math.round(currentCar.price_per_day)}`;
                document.getElementById('end_date').value = document.getElementById('start_date').value;
            }
        }

        // Submit Booking
        document.getElementById('booking-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = {
                car_id: document.getElementById('car-id').value,
                user_name: document.getElementById('user_name').value,
                user_email: document.getElementById('user_email').value,
                start_date: document.getElementById('start_date').value,
                end_date: document.getElementById('end_date').value,
                total_price: parseFloat(document.getElementById('total-val').innerText.replace('$', ''))
            };

            try {
                const response = await fetch('/api/bookings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();
                if (response.ok) {
                    alert('Booking Successful! We will contact you soon.');
                    closeModal();
                } else {
                    alert('Error: ' + JSON.stringify(result.errors));
                }
            } catch (error) {
                console.error('Booking error:', error);
            }
        });

        // Close on escape
        window.onkeydown = (e) => { if(e.key == 'Escape') closeModal(); }
    </script>
</body>
</html>
