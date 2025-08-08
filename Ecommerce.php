<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopTech - Plataforma de Comercio Electrónico</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .search-container {
            flex: 1;
            max-width: 500px;
            margin: 0 20px;
        }

        .search-box {
            width: 100%;
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            outline: none;
        }

        .user-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #ff6b6b;
            color: white;
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .cart-icon {
            position: relative;
            background: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff6b6b;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Navigation */
        nav {
            background: #fff;
            padding: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .nav-categories {
            display: flex;
            gap: 30px;
            overflow-x: auto;
        }

        .nav-categories a {
            text-decoration: none;
            color: #666;
            font-weight: 500;
            padding: 10px 0;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .nav-categories a:hover,
        .nav-categories a.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        /* Main Content */
        main {
            padding: 30px 0;
        }

        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect fill="%23667eea" width="1200" height="600"/><circle fill="%23764ba2" cx="300" cy="150" r="100" opacity="0.3"/><circle fill="%23f093fb" cx="900" cy="450" r="150" opacity="0.2"/></svg>');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 80px 0;
            margin-bottom: 40px;
            border-radius: 15px;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Products Grid */
        .section-title {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 40px;
            color: #333;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .product-image {
            height: 200px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
        }

        .product-image::after {
            content: '📱';
            font-size: 4rem;
        }

        .product-card:nth-child(2) .product-image::after { content: '💻'; }
        .product-card:nth-child(3) .product-image::after { content: '🎧'; }
        .product-card:nth-child(4) .product-image::after { content: '📷'; }
        .product-card:nth-child(5) .product-image::after { content: '⌚'; }
        .product-card:nth-child(6) .product-image::after { content: '🖥️'; }

        .product-info {
            padding: 20px;
        }

        .product-title {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .product-price {
            font-size: 1.5rem;
            color: #28a745;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 15px;
        }

        .stars {
            color: #ffd700;
        }

        .rating-text {
            color: #666;
            font-size: 0.9rem;
        }

        .add-to-cart {
            width: 100%;
            background: #667eea;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .add-to-cart:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            position: relative;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #666;
        }

        .close:hover {
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        /* Footer */
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 40px 0;
            margin-top: 50px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            margin-bottom: 15px;
            color: #667eea;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 8px;
        }

        .footer-section ul li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section ul li a:hover {
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }

            .search-container {
                order: 3;
                max-width: 100%;
                margin: 0;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .nav-categories {
                justify-content: center;
                flex-wrap: wrap;
                gap: 15px;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            }
        }

        /* Cart Summary */
        .cart-summary {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: none;
            z-index: 999;
            min-width: 300px;
        }

        .cart-summary.show {
            display: block;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-total {
            font-weight: bold;
            font-size: 1.2rem;
            color: #28a745;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="#" class="logo">SegiTech</a>
                
                <div class="search-container">
                    <input type="text" class="search-box" placeholder="Buscar productos, marcas y más..." id="searchInput">
                </div>
                
                <div class="user-actions">
                    <a href="#" class="btn btn-secondary" onclick="openModal('loginModal')">Iniciar Sesión</a>
                    <a href="#" class="btn btn-primary" onclick="openModal('registerModal')">Registrarse</a>
                    <a href="#" class="cart-icon" onclick="toggleCart()">
                        🛒 Carrito
                        <span class="cart-count" id="cartCount">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <div class="container">
            <div class="nav-categories">
                <a href="#" class="active" onclick="filterProducts('all')">Todos</a>
                <a href="#" onclick="filterProducts('electronics')">Electrónicos</a>
                <a href="#" onclick="filterProducts('computers')">Computadoras</a>
                <a href="#" onclick="filterProducts('phones')">Teléfonos</a>
                <a href="#" onclick="filterProducts('accessories')">Accesorios</a>
                <a href="#" onclick="filterProducts('home')">Hogar</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div class="container">
            <!-- Hero Section -->
            <section class="hero-section">
                <div class="hero-content">
                    <h1>Bienvenido a SegiTech</h1>
                    <p>Descubre los mejores productos de tecnología con ofertas increíbles y envío gratuito</p>
                    <a href="#products" class="btn btn-primary">Explorar Productos</a>
                </div>
            </section>

            <!-- Products Section -->
            <section id="products">
                <h2 class="section-title">Productos Destacados</h2>
                <div class="products-grid" id="productsGrid">
                    <!-- Products will be loaded here by JavaScript -->
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Sobre ShopTech</h3>
                    <ul>
                        <li><a href="#">Quiénes Somos</a></li>
                        <li><a href="#">Nuestra Historia</a></li>
                        <li><a href="#">Trabaja con Nosotros</a></li>
                        <li><a href="#">Prensa</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Ayuda</h3>
                    <ul>
                        <li><a href="#">Centro de Ayuda</a></li>
                        <li><a href="#">Cómo Comprar</a></li>
                        <li><a href="#">Cómo Vender</a></li>
                        <li><a href="#">Resolución de Problemas</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Términos y Condiciones</h3>
                    <ul>
                        <li><a href="#">Términos de Uso</a></li>
                        <li><a href="#">Política de Privacidad</a></li>
                        <li><a href="#">Política de Cookies</a></li>
                        <li><a href="#">Defensa del Consumidor</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Síguenos</h3>
                    <ul>
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Twitter</a></li>
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">YouTube</a></li>
                    </ul>
                </div>
            </div>
            <p>&copy; 2024 ShopTech. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('loginModal')">&times;</span>
            <h2>Iniciar Sesión</h2>
            <form id="loginForm">
                <div class="form-group">
                    <label for="loginEmail">Email:</label>
                    <input type="email" id="loginEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Contraseña:</label>
                    <input type="password" id="loginPassword" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Iniciar Sesión</button>
            </form>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('registerModal')">&times;</span>
            <h2>Registrarse</h2>
            <form id="registerForm">
                <div class="form-group">
                    <label for="registerName">Nombre Completo:</label>
                    <input type="text" id="registerName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="registerEmail">Email:</label>
                    <input type="email" id="registerEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="registerPassword">Contraseña:</label>
                    <input type="password" id="registerPassword" name="password" required>
                </div>
                <div class="form-group">
                    <label for="userType">Tipo de Usuario:</label>
                    <select id="userType" name="userType" required>
                        <option value="">Seleccionar...</option>
                        <option value="buyer">Comprador</option>
                        <option value="seller">Vendedor</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Registrarse</button>
            </form>
        </div>
    </div>

    <!-- Cart Summary -->
    <div id="cartSummary" class="cart-summary">
        <h3>Carrito de Compras</h3>
        <div id="cartItems"></div>
        <div class="cart-total" id="cartTotal">Total: $0</div>
        <button class="btn btn-primary" style="width: 100%; margin-top: 15px;" onclick="processPayment()">
            Proceder al Pago
        </button>
    </div>

    <script>
        // Sample product data
        const products = [
            {
                id: 1,
                name: "Smartphone Premium",
                price: 899,
                category: "phones",
                rating: 4.5,
                reviews: 234
            },
            {
                id: 2,
                name: "Laptop Gaming",
                price: 1299,
                category: "computers",
                rating: 4.8,
                reviews: 156
            },
            {
                id: 3,
                name: "Auriculares Bluetooth",
                price: 199,
                category: "accessories",
                rating: 4.3,
                reviews: 89
            },
            {
                id: 4,
                name: "Cámara Digital",
                price: 649,
                category: "electronics",
                rating: 4.6,
                reviews: 78
            },
            {
                id: 5,
                name: "Smartwatch",
                price: 349,
                category: "accessories",
                rating: 4.4,
                reviews: 123
            },
            {
                id: 6,
                name: "Monitor 4K",
                price: 599,
                category: "computers",
                rating: 4.7,
                reviews: 67
            }
        ];

        let cart = [];
        let currentUser = null;

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            displayProducts(products);
            updateCartDisplay();
        });

        // Display products
        function displayProducts(productsToShow) {
            const grid = document.getElementById('productsGrid');
            grid.innerHTML = '';

            productsToShow.forEach(product => {
                const productCard = createProductCard(product);
                grid.appendChild(productCard);
            });
        }

        // Create product card
        function createProductCard(product) {
            const card = document.createElement('div');
            card.className = 'product-card';
            card.innerHTML = `
                <div class="product-image"></div>
                <div class="product-info">
                    <h3 class="product-title">${product.name}</h3>
                    <div class="product-price">$${product.price}</div>
                    <div class="product-rating">
                        <span class="stars">${'★'.repeat(Math.floor(product.rating))}${'☆'.repeat(5-Math.floor(product.rating))}</span>
                        <span class="rating-text">${product.rating} (${product.reviews} reseñas)</span>
                    </div>
                    <button class="add-to-cart" onclick="addToCart(${product.id})">
                        Agregar al Carrito
                    </button>
                </div>
            `;
            return card;
        }

        // Filter products
        function filterProducts(category) {
            const filteredProducts = category === 'all' ? products : products.filter(p => p.category === category);
            displayProducts(filteredProducts);
            
            // Update active nav link
            document.querySelectorAll('.nav-categories a').forEach(link => {
                link.classList.remove('active');
            });
            event.target.classList.add('active');
        }

        // Add to cart
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            const existingItem = cart.find(item => item.id === productId);
            
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({...product, quantity: 1});
            }
            
            updateCartDisplay();
            showNotification('Producto agregado al carrito');
        }

        // Update cart display
        function updateCartDisplay() {
            const cartCount = document.getElementById('cartCount');
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            cartCount.textContent = totalItems;

            const cartItems = document.getElementById('cartItems');
            const cartTotal = document.getElementById('cartTotal');
            
            cartItems.innerHTML = '';
            let total = 0;

            cart.forEach(item => {
                const itemElement = document.createElement('div');
                itemElement.className = 'cart-item';
                itemElement.innerHTML = `
                    <span>${item.name} x${item.quantity}</span>
                    <span>$${item.price * item.quantity}</span>
                `;
                cartItems.appendChild(itemElement);
                total += item.price * item.quantity;
            });

            cartTotal.textContent = `Total: $${total}`;
        }

        // Toggle cart
        function toggleCart() {
            const cartSummary = document.getElementById('cartSummary');
            cartSummary.classList.toggle('show');
        }

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Form submissions
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            // Simulate login
            currentUser = { email: email, type: 'buyer' };
            showNotification('Inicio de sesión exitoso');
            closeModal('loginModal');
            updateUserInterface();
        });

        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('registerName').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const userType = document.getElementById('userType').value;
            
            // Simulate registration
            currentUser = { name: name, email: email, type: userType };
            showNotification('Registro exitoso');
            closeModal('registerModal');
            updateUserInterface();
        });

        // Update user interface after login
        function updateUserInterface() {
            const userActions = document.querySelector('.user-actions');
            if (currentUser) {
                userActions.innerHTML = `
                    <span>Hola, ${currentUser.name || currentUser.email}</span>
                    <a href="#" class="btn btn-secondary" onclick="logout()">Cerrar Sesión</a>
                    <a href="#" class="cart-icon" onclick="toggleCart()">
                        🛒 Carrito
                        <span class="cart-count" id="cartCount">${cart.reduce((sum, item) => sum + item.quantity, 0)}</span>
                    </a>
                `;
            }
        }

        // Logout
        function logout() {
            currentUser = null;
            cart = [];
            updateCartDisplay();
            location.reload();
        }

        // Process payment
        function processPayment() {
            if (cart.length === 0) {
                showNotification('El carrito está vacío');
                return;
            }
            
            if (!currentUser) {
                showNotification('Debe iniciar sesión para proceder al pago');
                openModal('loginModal');
                return;
            }

            // Simulate payment processing
            showNotification('Procesando pago... ¡Compra exitosa!');
            cart = [];
            updateCartDisplay();
            toggleCart();
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const filteredProducts = products.filter(product => 
                product.name.toLowerCase().includes(searchTerm)
            );
            displayProducts(filteredProducts);
        });

        // Show notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: #28a745;
                color: white;
                padding: 15px 30px;
                border-radius: 8px;
                z-index: 9999;
                font-weight: bold;
                box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            `;
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const modals = document.getElementsByClassName('modal');
            for (let modal of modals) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            }
            
            const cartSummary = document.getElementById('cartSummary');
            if (!cartSummary.contains(event.target) && !event.target.classList.contains('cart-icon')) {
                cartSummary.classList.remove('show');
            }
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
