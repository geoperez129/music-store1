<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Búsqueda | Music Store</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <section class="section" style="padding-top:120px;">
        <div class="container">
            <a href="{{ route('home') }}" class="section-link">← Volver al inicio</a>
            <h1 class="section-title" style="margin-top:10px;">Resultados para: "{{ $query }}"</h1>

            @if(empty($results))
                <p style="margin-top:20px;color:#64748b;">No encontramos productos con ese término.</p>
            @else
                <div class="products-grid" style="margin-top:25px;">
                    @foreach($results as $product)
                        <div class="product-card">
                            <div class="product-image">
                                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
                            </div>
                            <div class="product-info">
                                <span class="product-category">{{ $product['category'] }}</span>
                                <h3 class="product-name">{{ $product['name'] }}</h3>
                                <div class="product-price">
                                    <span class="price-current">${{ number_format($product['price'], 2) }}</span>
                                </div>
                                <a class="btn btn-primary" style="margin-top:12px;" href="{{ route('products.show', $product['id']) }}">Ver detalles</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</body>
</html>
