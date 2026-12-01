@extends('admin.layouts.app')

@section('title', 'Kaplama Çeşitleri Yönetimi')
@section('page_title', 'Kaplama Çeşitleri ve Teknolojiler')

@section('content')
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px;">
        <p style="margin: 0; color: var(--adm-muted);">Ana sayfa, Kaplama Teknolojileri ve Kaplama Çeşitleri sayfalarını buradan yönetebilirsiniz.</p>
        <a href="{{ route('admin.coatings.create') }}" class="adm-btn adm-btn-accent">+ Yeni Kaplama Çeşidi</a>
    </div>

    <div class="adm-card">
        @if ($coatings->isNotEmpty())
            <div style="overflow-x: auto;">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>No / Sıra</th>
                            <th>Görsel</th>
                            <th>Kaplama Adı</th>
                            <th>Durum</th>
                            <th style="text-align: right;">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($coatings as $coating)
                            <tr>
                                <td>
                                    <strong>{{ $coating->number }}</strong>
                                    <div style="font-size: 0.78rem; color: var(--adm-muted);">Sıra: {{ $coating->sort_order }}</div>
                                </td>
                                <td style="width: 78px;">
                                    @if ($coating->cardImageUrl() || $coating->bannerImageUrl())
                                        <img src="{{ $coating->cardImageUrl() ?: $coating->bannerImageUrl() }}" alt="" style="width: 58px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid var(--adm-border);">
                                    @else
                                        <span class="adm-badge">Görsel Yok</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $coating->name }}</strong>
                                    <div style="font-size: 0.8rem; color: var(--adm-muted);">{{ $coating->list_title }}</div>
                                </td>
                                <td>
                                    <span class="adm-badge {{ $coating->is_active ? 'adm-badge-green' : '' }}">
                                        {{ $coating->is_active ? 'Yayında' : 'Pasif' }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 6px;">
                                        <a href="{{ route('coatings.show', $coating->slug) }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Gör ↗</a>
                                        <a href="{{ route('admin.coatings.edit', $coating) }}" class="adm-btn adm-btn-outline adm-btn-sm">Düzenle</a>
                                        <form action="{{ route('admin.coatings.destroy', $coating) }}" method="POST" onsubmit="return confirm('Bu kaplama çeşidini silmek istediğinize emin misiniz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Sil</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="margin: 0; color: var(--adm-muted);">Henüz kaplama çeşidi eklenmemiş.</p>
        @endif
    </div>
@endsection
