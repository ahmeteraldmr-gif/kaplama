@extends('admin.layouts.app')

@section('title', 'Hizmetler')
@section('page_title', 'Hizmet Yönetimi')

@section('content')
    <div style="display: flex; justify-content: flex-end; margin-bottom: 16px;">
        <a href="{{ route('admin.services.create') }}" class="adm-btn adm-btn-accent">+ Yeni Hizmet Ekle</a>
    </div>

    <div class="adm-card">
        @if ($services->isNotEmpty())
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Görsel</th>
                        <th>Başlık</th>
                        <th>Kategori</th>
                        <th>Sıra</th>
                        <th>Durum</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td>
                                @if (!empty($service->image_path))
                                    <img src="{{ asset('storage/' . $service->image_path) }}" alt="" style="width: 56px; height: 40px; object-fit: cover; border-radius: 6px;">
                                @else
                                    <span class="adm-badge">Görsel Yok</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $service->title }}</strong>
                                <div style="font-size: 0.78rem; color: var(--adm-muted);">/hizmetler/{{ $service->slug }}</div>
                            </td>
                            <td>{{ $service->category ?: '—' }}</td>
                            <td>{{ $service->sort_order }}</td>
                            <td>
                                <span class="adm-badge {{ $service->is_active ? 'adm-badge-green' : '' }}">
                                    {{ $service->is_active ? 'Aktif' : 'Pasif' }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="adm-btn adm-btn-outline adm-btn-sm">Düzenle</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Bu hizmeti silmek istediğinize emin misiniz?')">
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
        @else
            <p style="margin: 0; color: var(--adm-muted);">Henüz hizmet eklenmemiş. Sağ üstten yeni bir hizmet ekleyebilirsiniz.</p>
        @endif
    </div>
@endsection
