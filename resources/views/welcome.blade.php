<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Store - Tu tienda de música</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="/" class="logo">
                    <i class="fas fa-music"></i>
                    <span>Music Store</span>
                </a>
                <nav class="nav">
                    <a href="/" class="nav-link active">Inicio</a>
                    <a href="#products" class="nav-link">Productos</a>
                    <a href="#categories" class="nav-link">Categorías</a>
                    <a href="#contact" class="nav-link">Contacto</a>
                </nav>
                <div class="header-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">Salir</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">Registro</a>
                    @endauth
                    <button class="search-btn" id="searchBtn">
                        <i class="fas fa-search"></i>
                    </button>
                    <button class="cart-btn" id="cartBtn">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </button>
                </div>
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
                <nav class="mobile-nav">
                    <a href="/" class="mobile-nav-link">Inicio</a>
                    <a href="#products" class="mobile-nav-link">Productos</a>
                    <a href="#categories" class="mobile-nav-link">Categorías</a>
                    <a href="#contact" class="mobile-nav-link">Contacto</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="mobile-nav-link">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="mobile-nav-link" style="background:none;border:none;text-align:left;width:100%;">Salir</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="mobile-nav-link">Login</a>
                        <a href="{{ route('register') }}" class="mobile-nav-link">Registro</a>
                    @endauth
                </nav>
            </div>

    <!-- Cart Overlay -->
    <div class="cart-overlay"></div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Descubre el sonido perfecto</h1>
            <p class="hero-subtitle">Instrumentos musicales, equipo de audio y accesorios de alta calidad para músicos profesionales y entusiastas.</p>
            <div class="hero-buttons">
                <a href="#products" class="btn btn-primary">Ver Productos</a>
                <a href="#categories" class="btn btn-secondary">Explorar Categorías</a>
            </div>
        </div>
        <div class="hero-overlay"></div>
    </section>

    <!-- Categories Section -->
    <section class="section" id="categories">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Categorías</h2>
                <span class="section-link">Encuentra lo que buscas <i class="fas fa-arrow-right"></i></span>
            </div>
            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-guitar"></i>
                    </div>
                    <h3 class="category-name">Guitarras</h3>
                    <span class="category-count">24 productos</span>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-microphone"></i>
                    </div>
                    <h3 class="category-name">Audio</h3>
                    <span class="category-count">18 productos</span>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-drum"></i>
                    </div>
                    <h3 class="category-name">Baterías</h3>
                    <span class="category-count">12 productos</span>
                </div>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-keyboard"></i>
                    </div>
                    <h3 class="category-name">Teclados</h3>
                    <span class="category-count">15 productos</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="section bg-light" id="products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Productos Destacados</h2>
                <span class="section-link">Ver todos <i class="fas fa-arrow-right"></i></span>
            </div>
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card" data-id="{{ $product['id'] }}">
                        <div class="product-image">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                            @if($product['badge'])
                                <div class="product-badge {{ str_contains($product['badge'], '-') ? 'sale' : '' }}">{{ $product['badge'] }}</div>
                            @endif
                            <div class="product-actions">
                                <a href="{{ route('products.show', $product['id']) }}" class="product-action-btn" title="Ver detalles"><i class="fas fa-eye"></i></a>
                                <button class="product-action-btn add-to-cart" title="Añadir al carrito"><i class="fas fa-shopping-cart"></i></button>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category">{{ $product['category'] }}</span>
                            <h3 class="product-name">{{ $product['name'] }}</h3>
                            <div class="product-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($product['rating']))
                                        <i class="fas fa-star"></i>
                                    @elseif($i - 0.5 <= $product['rating'])
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                                <span>({{ $product['reviews'] }})</span>
                            </div>
                            <div class="product-price">
                                @if($product['old_price'])
                                    <span class="price-old">${{ number_format($product['old_price'], 2) }}</span>
                                @endif
                                <span class="price-current">${{ number_format($product['price'], 2) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="feature-title">Envío Gratis</h3>
                    <p class="feature-desc">En pedidos mayores a $99</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Garantía</h3>
                    <p class="feature-desc">2 años de garantía</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h3 class="feature-title">Devolución</h3>
                    <p class="feature-desc">30 días sin costo</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">Soporte 24/7</h3>
                    <p class="feature-desc">Siempre disponibles</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter" id="contact">
        <div class="container">
            <div class="newsletter-content">
                <h2 class="newsletter-title">Únete a nuestro Newsletter</h2>
                <p class="newsletter-desc">Recibe ofertas exclusivas y las últimas novedades en instrumentos musicales.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="Tu correo electrónico" required>
                    <button type="submit" class="btn btn-primary">Suscribirse</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="/" class="logo">
                        <i class="fas fa-music"></i>
                        <span>Music Store</span>
                    </a>
                    <p style="color: rgba(255,255,255,0.7); margin-top: 15px; font-size: 0.95rem;">
                        Tu destino para instrumentos musicales de calidad profesional.
                    </p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Enlaces Rápidos</h4>
                    <ul>
                        <li><a href="#">Inicio</a></li>
                        <li><a href="#products">Productos</a></li>
                        <li><a href="#categories">Categorías</a></li>
                        <li><a href="#contact">Contacto</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Categorías</h4>
                    <ul>
                        <li><a href="#">Guitarras</a></li>
                        <li><a href="#">Baterías</a></li>
                        <li><a href="#">Teclados</a></li>
                        <li><a href="#">Audio</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contacto</h4>
                    <ul>
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> Calle Musical 123</a></li>
                        <li><a href="#"><i class="fas fa-phone"></i> +52 123 456 7890</a></li>
                        <li><a href="#"><i class="fas fa-envelope"></i> info@musicstore.com</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Music Store. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Carrito de Compras</h3>
            <button class="cart-close" id="cartClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be rendered here -->
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <strong id="cartTotal">$0.00</strong>
            </div>
            <div class="cart-actions">
                <a href="{{ route('checkout') }}" class="btn-checkout">Proceder al Pago</a>
                <button class="btn-clear-cart" id="clearCart">Vaciar Carrito</button>
            </div>
        </div>
    </div>

    <!-- Search Modal -->
    <div class="search-modal" id="searchModal">
        <div class="search-container">
            <div class="search-box">
                <div class="search-input-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Buscar productos..." id="searchInput">
                    <button class="btn btn-primary" id="searchGoBtn" style="padding: 8px 12px; border-radius: 10px;">Buscar</button>
                    <button class="search-close" id="searchClose">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <div class="toast-content">
            <i class="fas fa-check-circle"></i>
            <span id="toastMessage">Producto añadido al carrito</span>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
