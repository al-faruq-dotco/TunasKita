@extends('customer.layouts.app')

@section('content')

<style>
    .care-guide-page {
        max-width: 1200px;
        margin: auto;
        padding: 45px 20px 70px;
    }

    .guide-heading {
        margin-bottom: 28px;
    }

    .guide-heading h2 {
        color: #315c40;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .guide-heading p {
        color: #777;
        margin: 0;
    }

    /* FILTER */
    .guide-filter-box {
        background: white;
        padding: 22px;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(0,0,0,.04);
        margin-bottom: 30px;
    }

    .guide-filter-form {
        display: grid;
        grid-template-columns: 2fr 1.3fr auto;
        gap: 14px;
        align-items: center;
    }

    .guide-input {
        width: 100%;
        height: 48px;
        padding: 0 16px;
        border: 1px solid #dce7df;
        border-radius: 12px;
        outline: none;
        background: #fff;
        font-size: 14px;
    }

    .guide-input:focus {
        border-color: #315c40;
        box-shadow: 0 0 0 3px rgba(49,92,64,.10);
    }

    .guide-filter-actions {
        display: flex;
        gap: 9px;
    }

    .guide-filter-btn,
    .guide-reset-btn {
        height: 48px;
        padding: 0 23px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
        cursor: pointer;
    }

    .guide-filter-btn {
        background: #315c40;
        color: white;
        border: 1px solid #315c40;
    }

    .guide-filter-btn:hover {
        background: #244832;
        color: white;
    }

    .guide-reset-btn {
        background: white;
        color: #666;
        border: 1px solid #ddd;
    }

    .guide-reset-btn:hover {
        background: #f3f6f3;
        color: #315c40;
    }

    /* GRID KARTU */
    .guide-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
    }

    .guide-card {
        background: white;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0,0,0,.05);
        display: flex;
        flex-direction: column;
        transition: .25s ease;
    }

    .guide-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,.10);
    }

    .guide-image {
        width: 100%;
        height: 210px;
        object-fit: cover;
        display: block;
    }

    .guide-no-image {
        height: 210px;
        background: #edf4ed;
        color: #78917e;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .guide-card-body {
        padding: 23px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .guide-category {
        color: #438052;
        background: #edf6ee;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        align-self: flex-start;
        margin-bottom: 13px;
    }

    .guide-title {
        color: #315c40;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.5;
        margin-bottom: 12px;
    }

    .guide-description {
        color: #777;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 22px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .guide-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        align-self: flex-start;
        margin-top: auto;
        padding: 11px 21px;
        background: #315c40;
        color: white;
        border-radius: 50px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
    }

    .guide-button:hover {
        background: #244832;
        color: white;
    }

    /* KOSONG */
    .guide-empty {
        background: white;
        border-radius: 18px;
        padding: 55px 20px;
        text-align: center;
        color: #777;
    }

    .guide-empty h5 {
        color: #315c40;
        font-weight: 700;
        margin-bottom: 10px;
    }

    /* PAGINATION */
    .guide-pagination {
        margin-top: 35px;
    }

    @media (max-width: 900px) {
        .guide-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .guide-filter-form {
            grid-template-columns: 1fr 1fr;
        }

        .guide-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 600px) {
        .care-guide-page {
            padding: 30px 15px 50px;
        }

        .guide-grid {
            grid-template-columns: 1fr;
        }

        .guide-filter-form {
            grid-template-columns: 1fr;
        }

        .guide-filter-actions {
            grid-column: auto;
        }

        .guide-filter-actions a,
        .guide-filter-actions button {
            flex: 1;
        }

        .guide-heading h2 {
            font-size: 23px;
        }
    }
</style>

<div class="care-guide-page">

    {{-- HEADER --}}
    <div class="guide-heading">
        <h2>Panduan Perawatan Anggur</h2>
        <p>
            Pelajari cara merawat bibit anggur agar tumbuh sehat dan produktif.
        </p>
    </div>

    {{-- FILTER --}}
    <div class="guide-filter-box">
        <form action="{{ route('customer.care-guides.index') }}"
              method="GET"
              class="guide-filter-form">

            <input
                type="text"
                name="q"
                class="guide-input"
                placeholder="Cari judul panduan..."
                value="{{ request('q') }}"
            >

            <select name="category" class="guide-input">
                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <div class="guide-filter-actions">
                <button type="submit" class="guide-filter-btn">
                    Filter
                </button>

                <a href="{{ route('customer.care-guides.index') }}"
                   class="guide-reset-btn">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- JUMLAH HASIL --}}
    @if (request()->filled('q') || request()->filled('category'))
        <p class="text-muted mb-4">
            Menampilkan {{ $guides->total() }} panduan.
        </p>
    @endif

    {{-- DAFTAR PANDUAN --}}
    @if ($guides->count())

        <div class="guide-grid">

            @foreach ($guides as $guide)

                <div class="guide-card">

                    @if ($guide->image)
                        <img
                            src="{{ asset('storage/' . $guide->image) }}"
                            class="guide-image"
                            alt="{{ $guide->title }}"
                        >
                    @else
                        <div class="guide-no-image">
                            Tidak ada gambar
                        </div>
                    @endif

                    <div class="guide-card-body">

                        <span class="guide-category">
                            {{ $guide->category?->name ?? 'Panduan Umum' }}
                        </span>

                        <h5 class="guide-title">
                            {{ $guide->title }}
                        </h5>

                        <p class="guide-description">
                            {{ \Illuminate\Support\Str::limit(strip_tags($guide->content), 150) }}
                        </p>

                        <a
                            href="{{ route('customer.care-guides.show', $guide) }}"
                            class="guide-button"
                        >
                            Baca Selengkapnya →
                        </a>

                    </div>
                </div>

            @endforeach

        </div>

    @else

        <div class="guide-empty">
            <h5>Belum Ada Panduan</h5>
            <p class="mb-0">
                Panduan perawatan yang kamu cari belum tersedia.
            </p>
        </div>

    @endif

    {{-- PAGINATION --}}
    <div class="guide-pagination">
        {{ $guides->links() }}
    </div>

</div>

@endsection