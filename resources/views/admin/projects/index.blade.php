@extends('admin.layouts.app')

@section('title', 'Projeler & Referanslar')
@section('page_title', 'Proje ve Referans Yönetimi')

@section('content')
    <div style="display: flex; justify-content: flex-end; margin-bottom: 16px;">
        <a href="{{ route('admin.projects.create') }}" class="adm-btn adm-btn-accent">+ Yeni Proje Ekle</a>
    </div>

    <div class="adm-card">
        @if ($projects->isNotEmpty())
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Kapak</th>
                        <th>Proje Başlığı</th>
                        <th>Müşteri / Kurum</th>
                        <th>Kategori</th>
                        <th>Durum</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                        <tr>
                            <td>
                                @if (!empty($project->cover_image_path))
                                    <img src="{{ asset('storage/' . $project->cover_image_path) }}" alt="" style="width: 56px; height: 40px; object-fit: cover; border-radius: 6px;">
                                @else
                                    <span class="adm-badge">Görsel Yok</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $project->title }}</strong>
                                <div style="font-size: 0.78rem; color: var(--adm-muted);">/projeler/{{ $project->slug }}</div>
                            </td>
                            <td>{{ $project->client_name ?: '—' }}</td>
                            <td>{{ $project->category ?: '—' }}</td>
                            <td>
                                <span class="adm-badge {{ $project->is_active ? 'adm-badge-green' : '' }}">
                                    {{ $project->is_active ? 'Aktif' : 'Pasif' }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="adm-btn adm-btn-outline adm-btn-sm">Düzenle</a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Bu projeyi silmek istediğinize emin misiniz?')">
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
            <p style="margin: 0; color: var(--adm-muted);">Henüz proje veya referans eklenmemiş.</p>
        @endif
    </div>
@endsection
