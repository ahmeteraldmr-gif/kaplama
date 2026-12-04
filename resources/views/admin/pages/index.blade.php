@extends('admin.layouts.app')

@section('title', 'Sayfalar & SEO Yönetimi')
@section('page_title', 'Sayfa Başlıkları & SEO Yönetimi')

@section('content')
    <div class="adm-card">
        <div class="adm-card-head">
            <div>
                <h2>Ziyaretçi Sayfaları &amp; SEO</h2>
                <p class="adm-muted" style="margin: 4px 0 0;">Tüm ziyaretçi sayfalarının başlık, alt açıklama, SEO başlığı, meta açıklaması ve yayın durumunu düzenleyin.</p>
            </div>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Sayfa</th>
                        <th>URL / Slug</th>
                        <th>SEO Başlığı</th>
                        <th>Durum</th>
                        <th style="text-align: right;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pages as $pg)
                        <tr>
                            <td><strong>{{ $pg->name }}</strong></td>
                            <td><code>/{{ $pg->slug === 'home' ? '' : $pg->slug }}</code></td>
                            <td>{{ \Illuminate\Support\Str::limit($pg->seo_title ?: '—', 48) }}</td>
                            <td>
                                <span class="adm-badge {{ $pg->is_published ? 'adm-badge-success' : '' }}">
                                    {{ $pg->is_published ? 'Yayında' : 'Gizli' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.pages.edit', $pg) }}" class="adm-btn adm-btn-accent adm-btn-sm">Düzenle</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
