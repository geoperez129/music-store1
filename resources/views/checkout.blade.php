<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Music Store</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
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

    <div class="container" style="margin-top: 120px; margin-bottom: 60px; max-width: 800px;">
        <h1 style="font-size: 2.5rem; margin-bottom: 30px;">Proceder al Pago</h1>
        <div class="checkout-form" style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
            <p style="text-align: center; color: #6b7280; font-size: 1.1rem;">La página de checkout estará disponible próximamente.</p>
            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ route('home') }}" class="btn btn-primary" style="padding: 12px 24px;"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2024 Music Store. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>
</body>
</html>
