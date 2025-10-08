@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-light rounded-3">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Selamat Datang di Web Kami!</h1>
        <p class="col-md-8 fs-4">Ini adalah contoh penerapan slicing tempalate Bootstrap di Laravel.</p>
        <a href="#" class="btn btn-primary btn-lg">Pelajar Lebih Lanjut</a>
</div>
</div>

<div class="row g-4">
        <div class="col-md-6">
            <div class="h-100 p-5 bg-light border rounded-3">
                <h2>Layanan Kami</h2>
                <p>Kami menyediakan berbagai layanan yang dapat membantu bisnis Anda berkembang.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="h-100 p-5 bg-light border rounded-3">
                <h2>Produk Kami</h2>
                <p>Jelajahi berbagai produk unggulan kami yang inovatif dan berkualitas.</p>
            </div>
        </div>
    </div>
    @endsection
