<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['name'] }} - Music Store</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header simple -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="{{ route('home') }}" class="logo"><i class="fas fa-music"></i> <span>Music Store</span></a>
                <nav class="nav">
                    <a href="{{ route('home') }}" class="nav-link">Inicio</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="container" style="margin-top: 120px; margin-bottom: 60px;">
        <a href="{{ route('home') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #6366f1; text-decoration: none; font-weight: 500;">
            <i class="fas fa-arrow-left"></i> Volver al catálogo
        </a>
        <div class="product-detail" style="display: flex; gap: 50px; flex-wrap: wrap; margin-top: 40px;">
            <div class="product-image" style="flex: 1; min-width: 350px;">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" style="width: 100%; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            </div>
            <div class="product-info" style="flex: 1; min-width: 350px;">
                <span class="product-category" style="color: #6366f1; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">{{ $product['category'] }}</span>
                <h1 style="font-size: 2.8rem; margin: 15px 0; line-height: 1.2; color: #111827;">{{ $product['name'] }}</h1>

                <div class="product-rating" style="margin-bottom: 25px;">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($product['rating']))
                            <i class="fas fa-star" style="color: #fbbf24;"></i>
                        @elseif($i - 0.5 <= $product['rating'])
                            <i class="fas fa-star-half-alt" style="color: #fbbf24;"></i>
                        @else
                            <i class="far fa-star" style="color: #fbbf24;"></i>
                        @endif
                    @endfor
                    <span style="color: #6b7280; margin-left: 12px; font-size: 0.95rem;">({{ $product['reviews'] }} reseñas verificadas)</span>
                </div>

                <p style="font-size: 1.1rem; line-height: 1.8; color: #4b5563; margin-bottom: 35px;">{{ $product['description'] }}</p>

                <div class="product-price" style="margin-bottom: 35px; font-size: 2.2rem; font-weight: 700; color: #1f2937;">
                    @if($product['old_price'])
                        <span class="price-old" style="text-decoration: line-through; color: #9ca3af; font-size: 1.4rem; margin-right: 15px;">${{ number_format($product['old_price'], 2) }}</span>
                    @endif
                    <span class="price-current">${{ number_format($product['price'], 2) }}</span>
                </div>

                <div style="display: flex; gap: 15px; align-items: center;">
                    <button class="btn btn-primary" style="padding: 16px 32px; font-size: 1.1rem; display: inline-flex; align-items: center; gap: 10px;">
                        <i class="fas fa-shopping-cart"></i> Añadir al Carrito
                    </button>
                    <button class="btn btn-secondary" style="padding: 16px 32px; font-size: 1.1rem;">
                        <i class="far fa-heart"></i>
                    </button>
                </div>

                <div style="margin-top: 40px; padding-top: 30px; border-top: 1px solid #e5e7eb;">
                    <p style="font-size: 0.95rem; color: #6b7280;"><i class="fas fa-check-circle" style="color: #10b981; margin-right: 8px;"></i> Envío gratis en compras mayores a $99</p>
                    <p style="font-size: 0.95rem; color: #6b7280; margin-top: 8px;"><i class="fas fa-undo" style="color: #10b981; margin-right: 8px;"></i> Devolución gratuita dentro de 30 días</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="{{ route('home') }}" class="logo"><i class="fas fa-music"></i> <span>Music Store</span></a>
                    <p style="color: rgba(255,255,255,0.7); margin-top: 15px; font-size: 0.95rem;">Tu destino para instrumentos musicales de calidad profesional.</p>
                    <div class="footer-social" style="margin-top: 20px;">
                        <a href="#" style="color: white; margin-right: 15px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="color: white; margin-right: 15px;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: white; margin-right: 15px;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: white;"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Enlaces Rápidos</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Inicio</a></li>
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
                        <li><a href="tel:+521234567890"><i class="fas fa-phone"></i> +52 123 456 7890</a></li>
                        <li><a href="mailto:info@musicstore.com"><i class="fas fa-envelope"></i> info@musicstore.com</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Music Store. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
