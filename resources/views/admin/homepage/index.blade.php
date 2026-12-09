@extends('admin.layouts.app')

@section('title', 'Ana Sayfa & Video Yönetimi')
@section('page_title', 'Ana Sayfa Bölümleri & Videolar')

@section('content')
    <div class="adm-card">
        <div class="adm-card-head">
            <div>
                <h2>Ana Sayfa Bölümleri</h2>
                <p class="adm-muted" style="margin: 4px 0 0;">Hero videosu, ikinci üretim videosu, bölüm başlıkları, butonlar, sıralama ve görünürlük ayarları.</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Ana Sayfayı Önizle &nearr;</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Sıra</th>
                        <th>Bölüm</th>
                        <th>Başlık</th>
                        <th>Medya</th>
                        <th>Durum</th>
                        <th style="text-align: right;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sections as $section)
                        <tr>
                            <td><strong>#{{ $section->sort_order }}</strong></td>
                            <td>
                                <strong>{{ $section->label }}</strong>
                                <div class="adm-muted" style="font-size: 0.78rem;"><code>{{ $section->key }}</code></div>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($section->title ?: '—', 52) }}</td>
                            <td>
                                @if ($section->video_path)
                                    <span class="adm-badge">Video + Poster</span>
                                @elseif ($section->image_path)
                                    <span class="adm-badge">Görsel</span>
                                @else
                                    <span class="adm-muted">Metin / Dinamik</span>
                                @endif
                            </td>
                            <td>
                                <span class="adm-badge {{ $section->is_visible ? 'adm-badge-success' : '' }}">
                                    {{ $section->is_visible ? 'Yayında' : 'Gizli' }}
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="{{ route('admin.homepage.toggle', $section) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="adm-btn adm-btn-outline adm-btn-sm">
                                        {{ $section->is_visible ? 'Gizle' : 'Yayınla' }}
                                    </button>
                                </form>
                                @if ($section->key === 'approach')
                                    <a href="{{ route('admin.about.edit') }}#admin-sec-approach" class="adm-btn adm-btn-secondary adm-btn-sm">4 Aşama</a>
                                @endif
                                <a href="{{ route('admin.homepage.edit', $section) }}" class="adm-btn adm-btn-accent adm-btn-sm">Düzenle</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
