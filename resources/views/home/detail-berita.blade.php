@extends('layouts.app')

@section('title', $berita->judul . ' | Portal Pemko Padangsidimpuan')

@section('content')

<style>
    .news-detail-section {
        padding: 60px 0 80px;
        background: #f8faff;
        min-height: 70vh;
    }

    .news-detail-container {
        max-width: 900px;
        margin: auto;
        padding: 0 20px;
    }

    .news-breadcrumb {
        margin-bottom: 30px;
        font-size: 14px;
        color: #64748b;
    }

    .news-breadcrumb a {
        color: #3045c5;
        text-decoration: none;
    }

    .news-detail-card {
        background: white;
        padding: 35px;
        border-radius: 16px;
        box-shadow: 0 5px 25px rgba(0,0,0,.05);
    }

    .news-detail-category {
        display: inline-block;
        padding: 8px 15px;
        background: #eef1ff;
        color: #3045c5;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .news-detail-title {
        font-size: 32px;
        line-height: 1.4;
        color: #172554;
        margin-bottom: 18px;
    }

    .news-detail-date {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .news-detail-image {
        width: 100%;
        max-height: 480px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .news-detail-summary {
        font-size: 17px;
        line-height: 1.8;
        font-weight: 600;
        color: #475569;
        margin-bottom: 25px;
    }

    .news-detail-content {
        font-size: 16px;
        line-height: 1.9;
        color: #334155;
        white-space: pre-line;
    }

    .news-back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 35px;
        padding: 12px 20px;
        background: #3045c5;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
    }

    .news-back-button:hover {
        background: #2436a5;
        color: white;
    }

    @media(max-width: 600px) {
        .news-detail-card {
            padding: 22px;
        }

        .news-detail-title {
            font-size: 24px;
        }
    }
</style>

<section class="news-detail-section">

    <div class="news-detail-container">

        <div class="news-breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            &nbsp; / &nbsp;
            <a href="{{ url('/#berita') }}">Berita</a>
            &nbsp; / &nbsp;
            Detail Berita
        </div>

        <article class="news-detail-card">

            <span class="news-detail-category">
                BERITA PEMERINTAH KOTA
            </span>

            <h1 class="news-detail-title">
                {{ $berita->judul }}
            </h1>

            <div class="news-detail-date">
                <i class="bi bi-calendar3"></i>

                {{ ($berita->tanggal_publikasi ?? $berita->created_at)->format('d F Y') }}
            </div>

            @if($berita->gambar)
                <img
                    src="{{ asset('storage/' . $berita->gambar) }}"
                    alt="{{ $berita->judul }}"
                    class="news-detail-image"
                >
            @endif

            @if($berita->ringkasan)
                <div class="news-detail-summary">
                    {{ $berita->ringkasan }}
                </div>
            @endif

            <div class="news-detail-content">{!! nl2br(e($berita->konten)) !!}</div>

            <a href="{{ url('/#berita') }}" class="news-back-button">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Berita
            </a>

        </article>

    </div>

</section>

@endsection