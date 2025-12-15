@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-center text-white d-flex align-items-center justify-content-center"
    style="background-image: url('{{ asset('images/aboutus.jpg') }}'); background-size: cover; background-position: center; height: 60vh;">
    <div class="overlay"></div>
    <div class="position-relative z-2">
        <h2 class="fw-bold display-4">Batik Nugroho</h2>
    </div>
</section>

<!-- Konten About Us -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <h2 class="text-center fw-bold mb-4">Tentang Kami</h2>
                <p class="text-muted text-center">
                    Batik Nugroho adalah toko batik asal Pekalongan yang berdiri sejak 2011, berkomitmen melestarikan budaya batik Indonesia melalui karya berkualitas tinggi. Kami menghadirkan berbagai pilihan batik tulis, cap, dan modern dengan motif khas seperti Flora dan Fauna. Setiap produk dibuat oleh pengrajin lokal berpengalaman, mengutamakan keindahan, kenyamanan, dan nilai seni, menjadikan Batik Nugroho pilihan tepat bagi pecinta batik tradisional maupun modern.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection