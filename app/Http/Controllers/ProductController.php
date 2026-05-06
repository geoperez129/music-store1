<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = $this->getSampleProducts();
        return view('welcome', compact('products'));
    }

    public function show($id)
    {
        $product = collect($this->getSampleProducts())->firstWhere('id', $id);
        if (!$product) {
            abort(404, 'Producto no encontrado');
        }
        return view('products.show', ['product' => $product]);
    }

    private function getSampleProducts()
    {
        return [
            [
                'id' => 1,
                'name' => 'Guitarra Eléctrica Fender Stratocaster',
                'category' => 'Guitarras',
                'price' => 1299.99,
                'old_price' => 1499.99,
                'badge' => 'Oferta',
                'image' => 'https://images.unsplash.com/photo-1550985543-f47f38aee57e?w=400&h=300&fit=crop',
                'rating' => 4.8,
                'reviews' => 124,
                'description' => 'Guitarra eléctrica icónica con triple pastilla single-coil. Cuerpo de aliso, mástil de arce y diapasón de palisandro. Sonido clásico y versátil.'
            ],
            [
                'id' => 2,
                'name' => 'Batería Acústica Pearl Export',
                'category' => 'Baterías',
                'price' => 899.99,
                'old_price' => null,
                'badge' => null,
                'image' => 'https://images.unsplash.com/photo-1516924962500-2b4b3b99ea02?w=400&h=300&fit=crop',
                'rating' => 4.6,
                'reviews' => 89,
                'description' => 'Set de batería acústica de 5 piezas: bombo, caja, 3 toms. Incluye pedales de hi-hat y bombo, y todos los herrajes. Ideal para principiantes e intermedios.'
            ],
            [
                'id' => 3,
                'name' => 'Micrófono Shure SM58',
                'category' => 'Audio',
                'price' => 159.99,
                'old_price' => 199.99,
                'badge' => 'Nuevo',
                'image' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?w=400&h=300&fit=crop',
                'rating' => 4.9,
                'reviews' => 215,
                'description' => 'Micrófono vocal dinámico legendario. Patrón cardioide que aísla la fuente de sonido. Respuesta de frecuencia personalizada para voz.'
            ],
            [
                'id' => 4,
                'name' => 'Teclado Yamaha PSR-E373',
                'category' => 'Teclados',
                'price' => 349.99,
                'old_price' => null,
                'badge' => null,
                'image' => 'https://images.unsplash.com/photo-1587825140705-daa528d0f9c9?w=400&h=300&fit=crop',
                'rating' => 4.7,
                'reviews' => 156,
                'description' => 'Teclado portátil con 61 teclas sensibles a la velocidad. 512 voces, 135 estilos de accompaniment, y funciones de aprendizaje integradas.'
            ],
            [
                'id' => 5,
                'name' => 'Mesa de Mezcla Behringer Xenyx 1204FX',
                'category' => 'Audio',
                'price' => 199.99,
                'old_price' => 249.99,
                'badge' => 'Oferta',
                'image' => 'https://images.unsplash.com/photo-1558664734-68b995f6f112?w=400&h=300&fit=crop',
                'rating' => 4.5,
                'reviews' => 78,
                'description' => 'Mesa de mezcla analógica de 12 canales con procesador de efectos integrado. Ideal para grabaciones caseras y pequeños eventos.'
            ],
            [
                'id' => 6,
                'name' => 'Pedal de Efectos Boss DS-1',
                'category' => 'Accesorios',
                'price' => 79.99,
                'old_price' => null,
                'badge' => null,
                'image' => 'https://images.unsplash.com/photo-1493225255756-d9584f8606e9?w=400&h=300&fit=crop',
                'rating' => 4.8,
                'reviews' => 312,
                'description' => 'Pedal de distorsión clásico. Sonido agresivo y sustain largo. Perfecto para rock y metal.'
            ],
        ];
    }
}
