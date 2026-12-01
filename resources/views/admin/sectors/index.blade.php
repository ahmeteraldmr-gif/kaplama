@extends('admin.layouts.app')

@section('title', 'Sektörler Yönetimi')
@section('page_title', 'Sektörler ve Uygulama Alanları')

@section('content')
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px;">
        <p style="margin: 0; color: var(--adm-muted);">Ana sayfa ve Sektörler sayfasında listelenen sektörleri yönetin.</p>
        <a href="{{ route('admin.sectors.create') }}" class="adm-btn adm-btn-accent">+ Yeni Sektör Ekle</a>
    </div>

    <div class="adm-card">
        @if ($sectors->isNotEmpty())
            <div style="overflow-x: auto;">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>No / Sıra</th>
                            <th>Görsel</th>
                            <th>Sektör Adı</th>
                            <th>Durum</th>
                            <th style="text-align: right;">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sectors as $sector)
                            <tr>
                                <td>
                                    <strong>{{ $sector->number }}</strong>
                                    <div style="font-size: 0.78rem; color: var(--adm-muted);">Sıra: {{ $sector->sort_order }}</div>
                                </td>
                                <td style="width: 78px;">
                                    @if ($sector->imageUrl())
                                        <img src="{{ $sector->imageUrl() }}" alt="" style="width: 58px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid var(--adm-border);">
                                    @else
                                        <span class="adm-badge">Görsel Yok</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $sector->name }}</strong>
                                    @if ($sector->description)
                                        <div style="font-size: 0.8rem; color: var(--adm-muted);">{{ \Illuminate\Support\Str::limit($sector->description, 90) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="adm-badge {{ $sector->is_active ? 'adm-badge-green' : '' }}">
                                        {{ $sector->is_active ? 'Yayında' : 'Pasif' }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 6px;">
                                        <a href="{{ route('admin.sectors.edit', $sector) }}" class="adm-btn adm-btn-outline adm-btn-sm">Düzenle</a>
                                        <form action="{{ route('admin.sectors.destroy', $sector) }}" method="POST" onsubmit="return confirm('Bu sektörü silmek istediğinize emin misiniz?')">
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
            <p style="margin: 0; color: var(--adm-muted);">Henüz sektör tanımlanmamış.</p>
        @endif
    </div>
@endsection
