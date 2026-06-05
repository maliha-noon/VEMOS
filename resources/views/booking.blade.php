<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VEMOS - Luxury Car Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: #0a0a0f;
            color: #ffffff;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 18px 10%;
            background: #0a0a0f;
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            border-bottom: 1px solid #1a1a2e;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, #4a4aff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: #c0c0c0;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #6a6aff;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 100px 5% 50px;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 {
            font-size: 48px;
            background: linear-gradient(135deg, #ffffff, #6a6aff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .header p {
            color: #808090;
            font-size: 18px;
        }

        .filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: #111118;
            border: 1px solid #2a2a3e;
            color: #c0c0d0;
            padding: 10px 25px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #4a4aff;
            color: #ffffff;
        }

        .car-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .car-card {
            background: #111118;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #2a2a3e;
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .car-card:hover {
            transform: translateY(-10px);
            border-color: #4a4aff;
            box-shadow: 0 20px 40px rgba(74, 74, 255, 0.2);
        }

        .car-image {
            width: 100%;
            height: 240px;
            background: #050505;
            position: relative;
            overflow: hidden;
        }

        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .car-card:hover .car-image img {
            transform: scale(1.1);
        }

        .car-info {
            padding: 20px;
        }

        .car-category {
            display: inline-block;
            background: rgba(74, 74, 255, 0.15);
            color: #8a8aff;
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .car-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #ffffff;
        }

        .car-specs {
            display: flex;
            gap: 15px;
            margin: 15px 0;
            color: #808090;
            font-size: 13px;
            flex-wrap: wrap;
        }

        .car-specs span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .car-color {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 10px 0;
            padding: 5px 12px;
            background: #1a1a2e;
            border-radius: 20px;
            width: fit-content;
        }

        .color-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 2px white;
        }

        .car-price {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #2a2a3e;
        }

        .price {
            font-size: 28px;
            font-weight: 800;
            color: #8a8aff;
        }

        .price small {
            font-size: 14px;
            color: #606070;
        }

        .book-btn {
            background: #4a4aff;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .book-btn:hover {
            background: #6a6aff;
            transform: scale(1.05);
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .page-btn {
            background: #111118;
            border: 1px solid #2a2a3e;
            color: #c0c0d0;
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .page-btn:hover:not(:disabled) {
            background: #4a4aff;
            color: white;
        }

        .page-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .page-numbers {
            display: flex;
            gap: 8px;
        }

        .page-number {
            background: #111118;
            border: 1px solid #2a2a3e;
            color: #c0c0d0;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .page-number:hover,
        .page-number.active {
            background: #4a4aff;
            color: white;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 10, 15, 0.98);
            backdrop-filter: blur(10px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #111118;
            max-width: 1000px;
            width: 90%;
            border-radius: 20px;
            padding: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            border: 1px solid #2a2a3e;
            position: relative;
            animation: modalIn 0.3s ease;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 30px;
            cursor: pointer;
            color: #808090;
            transition: 0.3s;
        }

        .close-modal:hover {
            color: #8a8aff;
            transform: rotate(90deg);
        }

        .modal-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #8a8aff;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            background: #0a0a0f;
            border: 1px solid #2a2a3e;
            border-radius: 8px;
            color: white;
            font-size: 14px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4a4aff;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .total-price {
            background: #0a0a0f;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #2a2a3e;
            margin: 15px 0;
        }

        .total-price span {
            font-size: 28px;
            font-weight: 800;
            color: #8a8aff;
        }

        .submit-btn {
            width: 100%;
            background: #4a4aff;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: #6a6aff;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .modal-content {
                grid-template-columns: 1fr;
                max-height: 90vh;
                overflow-y: auto;
            }
            .header h1 {
                font-size: 32px;
            }
            .car-grid {
                grid-template-columns: 1fr;
            }
            .navbar {
                padding: 15px 5%;
            }
            .nav-links {
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="#" class="logo">VEMOS</a>
        <div class="nav-links">
            <a href="/">Home</a>
            <a href="/booking">Booking</a>
            <a href="/dashboard">Dashboard</a>
            <a onclick="localStorage.removeItem('user'); window.location.href='/'" style="cursor: pointer;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h1>The Vemos Booking</h1>
            <p>Select from our curated collection of high-performance vehicles</p>
        </div>

        <div class="filters">
            <button class="filter-btn active" data-filter="all">ALL</button>
            <button class="filter-btn" data-filter="SPORT">SPORT</button>
            <button class="filter-btn" data-filter="SUPERCAR">SUPERCAR</button>
            <button class="filter-btn" data-filter="SUV">SUV</button>
            <button class="filter-btn" data-filter="ELECTRIC">ELECTRIC</button>
        </div>

        <div class="car-grid" id="carGrid"></div>

        <div class="pagination">
            <button class="page-btn" id="prevBtn" disabled>← Previous</button>
            <div class="page-numbers" id="pageNumbers"></div>
            <button class="page-btn" id="nextBtn">Next →</button>
        </div>
    </div>

    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div style="position: sticky; top: 0;">
                <img id="modalImage" class="modal-image" src="" alt="Car Image">
                <h2 id="modalTitle" style="color: #8a8aff; margin-bottom: 10px; margin-top: 15px;"></h2>
                <p id="modalDesc" style="color: #808090; line-height: 1.6;"></p>
                <div id="modalSpecs" style="margin-top: 15px; color: #606070;"></div>
            </div>
            <div>
                <h3 style="color: #8a8aff; margin-bottom: 20px;">Complete Booking</h3>
                <form id="bookingForm">
                    <input type="hidden" id="carId">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="userName" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" id="userEmail" required placeholder="john@example.com">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Arrival Date</label>
                            <input type="date" id="startDate" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Card Number</label>
                            <input type="text" id="cardNumber" required placeholder="1234 5678 9012 3456">
                        </div>
                    </div>
                    <div class="form-row">
                        <input type="hidden" id="expiry" value="00/00">
                        <input type="hidden" id="cvv" value="000">
                    </div>
                    <div class="total-price">
                        <p>Total Price</p>
                        <span id="totalPrice">$0</span>
                    </div>
                    <button type="submit" class="submit-btn">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let cars = [];
        let currentFilter = "all";
        let currentCar = null;
        let currentPage = 1;
        const itemsPerPage = 9;

        async function fetchCars() {
            try {
                console.log("Fetching cars...");
                const response = await fetch('/api/cars?all=1');
                const data = await response.json();
                console.log("Cars data received:", data);
                
                cars = data.data || (Array.isArray(data) ? data : []);
                
                if (cars.length === 0) {
                    document.getElementById("carGrid").innerHTML = "<p style='grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 3rem;'>No luxury vehicles currently available.</p>";
                } else {
                    displayCars();
                }
            } catch (error) {
                console.error('Error fetching cars:', error);
                document.getElementById("carGrid").innerHTML = "<p style='grid-column: 1/-1; text-align: center; color: #ef4444; padding: 3rem;'>Failed to load vehicles. Please refresh the page.</p>";
            }
        }

        function getFilteredCars() {
            if (currentFilter === "all") return cars;
            return cars.filter(car => car.type.toUpperCase().includes(currentFilter.toUpperCase()));
        }

        function getPaginatedCars() {
            const filtered = getFilteredCars();
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            return filtered.slice(start, end);
        }

        function getTotalPages() {
            const filtered = getFilteredCars();
            return Math.ceil(filtered.length / itemsPerPage);
        }

        function displayCars() {
            const paginatedCars = getPaginatedCars();
            const grid = document.getElementById("carGrid");
            grid.innerHTML = "";
            
            paginatedCars.forEach((car) => {
                const card = document.createElement("div");
                card.className = "car-card";
                card.innerHTML = `
                    <div class="car-image">
                        <img src="${car.image}" alt="${car.name}">
                    </div>
                    <div class="car-info">
                        <div class="car-category">${car.type}</div>
                        <h3 class="car-title">${car.name}</h3>
                        <div class="car-specs">
                            <span>⚡ ${car.speed}</span>
                            <span>🔧 ${car.transmission}</span>
                            <span>👥 ${car.seats} Seats</span>
                        </div>
                        <div class="car-price">
                            <div class="price">$${Math.round(car.price_per_day)}<small>/day</small></div>
                            <button class="book-btn" onclick="event.stopPropagation(); openModal(${car.id})">Book Now</button>
                        </div>
                    </div>
                `;
                card.onclick = () => openModal(car.id);
                grid.appendChild(card);
            });
            
            updatePagination();
        }

        function updatePagination() {
            const totalPages = getTotalPages();
            document.getElementById("prevBtn").disabled = currentPage === 1;
            document.getElementById("nextBtn").disabled = currentPage === totalPages;
            
            const pageNumbers = document.getElementById("pageNumbers");
            pageNumbers.innerHTML = "";
            
            for (let i = 1; i <= totalPages; i++) {
                const pageSpan = document.createElement("span");
                pageSpan.className = `page-number ${i === currentPage ? 'active' : ''}`;
                pageSpan.innerText = i;
                pageSpan.onclick = () => {
                    currentPage = i;
                    displayCars();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                };
                pageNumbers.appendChild(pageSpan);
            }
        }

        function openModal(id) {
            currentCar = cars.find(c => c.id === id);
            if (!currentCar) return;
            
            document.getElementById("modalImage").src = currentCar.image;
            document.getElementById("modalTitle").innerText = currentCar.name;
            document.getElementById("modalDesc").innerText = currentCar.description;
            document.getElementById("modalSpecs").innerHTML = `⚡ ${currentCar.speed} | 🔧 ${currentCar.transmission} | 👥 ${currentCar.seats} Seats`;
            document.getElementById("carId").value = currentCar.id;
            document.getElementById("totalPrice").innerText = `$${Math.round(currentCar.price_per_day)}`;
            document.getElementById("bookingModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("bookingModal").style.display = "none";
        }

        function calculateTotal() {
            // Price is now just based on selected vehicle flat rate for now as return date is removed
            if (currentCar) {
                document.getElementById("totalPrice").innerText = `$${Math.round(currentCar.price_per_day)}`;
            }
        }

        const today = new Date().toISOString().split("T")[0];
        document.getElementById("startDate").min = today;

        document.getElementById("startDate").addEventListener("change", calculateTotal);
        
        document.getElementById("prevBtn").addEventListener("click", () => {
            if (currentPage > 1) {
                currentPage--;
                displayCars();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
        
        document.getElementById("nextBtn").addEventListener("click", () => {
            if (currentPage < getTotalPages()) {
                currentPage++;
                displayCars();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
        
        document.querySelectorAll(".filter-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
                currentFilter = btn.dataset.filter;
                currentPage = 1;
                displayCars();
            });
        });

        document.getElementById("bookingForm").addEventListener("submit", async (e) => {
            e.preventDefault();
            
            const formData = {
                car_id: document.getElementById("carId").value,
                user_name: document.getElementById("userName").value,
                user_email: document.getElementById("userEmail").value,
                start_date: document.getElementById("startDate").value,
                end_date: document.getElementById("startDate").value, // Using same date as no return date provided
                total_price: parseFloat(document.getElementById("totalPrice").innerText.replace('$', ''))
            };

            try {
                const response = await fetch('/api/bookings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                if (response.ok) {
                    alert(`✓ BOOKING CONFIRMED!\n\nVehicle: ${currentCar?.name}\nTotal: ${document.getElementById("totalPrice").innerText}\n\nThank you for choosing VEMOS Luxury.`);
                    closeModal();
                } else {
                    const data = await response.json();
                    alert('Booking failed: ' + (data.message || 'Unknown error'));
                }
            } catch (err) {
                console.error(err);
                alert('Something went wrong. Please try again.');
            }
        });

        window.onclick = (e) => {
            if (e.target === document.getElementById("bookingModal")) {
                closeModal();
            }
        };

        fetchCars();
    </script>
</body>
</html>