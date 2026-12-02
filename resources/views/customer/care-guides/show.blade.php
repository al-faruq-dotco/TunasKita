@extends('customer.layouts.app')

@section('content')
<div class="container py-5">

    <div class="mx-auto" style="max-width: 1000px;">

        {{-- Tombol kembali --}}
        <div class="mb-4">
            <a href="{{ route('customer.care-guides.index') }}"
               class="text-decoration-none fw-semibold"
               style="color: #315c40;">
                ← Kembali ke Panduan
            </a>
        </div>

        {{-- Card detail panduan --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

            {{-- Gambar utama --}}
            @if ($careGuide->image)
                <div style="width: 100%; height: 360px; overflow: hidden;">
                    <img
                        src="{{ asset('storage/' . $careGuide->image) }}"
                        alt="{{ $careGuide->title }}"
                        style="width: 100%; height: 100%; object-fit: cover; display: block;"
                    >
                </div>
            @endif

            <div class="card-body p-4 p-md-5">

                {{-- Kategori --}}
                <div class="mb-3">
                    <span class="badge rounded-pill px-3 py-2"
                          style="background-color: #e5f3e9; color: #315c40;">
                        {{ $careGuide->category?->name ?? 'Panduan Umum' }}
                    </span>
                </div>

                {{-- Judul --}}
                <h1 class="fw-bold mb-3"
                    style="color: #315c40; line-height: 1.4;">
                    {{ $careGuide->title }}
                </h1>

                {{-- Informasi penulis --}}
                <div class="d-flex flex-wrap align-items-center gap-2 text-muted mb-4">
                    <span>✍️ {{ $careGuide->author?->name ?? 'Admin TunasKita' }}</span>
                    <span>•</span>
                    <span>📅 {{ $careGuide->created_at->format('d M Y') }}</span>
                </div>

                <hr>

                {{-- Isi panduan --}}
                <article class="mt-4"
                         style="
                            color: #444;
                            font-size: 16px;
                            line-height: 2;
                            white-space: pre-line;
                            overflow-wrap: break-word;
                         ">
                    {{ $careGuide->content }}
                </article>

            </div>
        </div>

        {{-- Tips tambahan --}}
        <div class="mt-4 p-4 rounded-4"
             style="background-color: #e8f0df; border-left: 5px solid #315c40;">

            <h5 class="fw-bold mb-2" style="color: #315c40;">
                🌱 Tips TunasKita
            </h5>

            <p class="mb-0 text-muted" style="line-height: 1.8;">
                Rawat bibit anggur secara rutin dengan memperhatikan
                penyiraman, pencahayaan, pemupukan, dan kondisi media tanam
                agar tanaman tumbuh sehat dan produktif.
            </p>

        </div>

    </div>
</div>
@endsection