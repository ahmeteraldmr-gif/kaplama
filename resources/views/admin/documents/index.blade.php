@extends('admin.layouts.app')

@section('title', 'Belgeler & Analiz Raporları')
@section('page_title', 'Belgeler & Laboratuvar Analiz Raporları')

@section('content')
    <div class="adm-card" style="margin-bottom: 24px;">
        <div class="adm-card-head">
            <div>
                <h2>Resmi Belgeler ve Analiz Raporları</h2>
                <p class="adm-muted" style="margin: 4px 0 0;">İşletme Kayıt Belgesi ve bağımsız laboratuvar Migrasyon Testi Raporunu yönetin. Sahip olunmayan ISO sertifikaları eklenmemelidir.</p>
            </div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('about') }}#isletme-kayit-belgesi" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Sitede Gör &nearr;</a>
                <a href="{{ route('admin.documents.create') }}" class="adm-btn adm-btn-accent adm-btn-sm">+ Yeni Belge Ekle</a>
            </div>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Sıra</th>
                        <th>Önizleme</th>
                        <th>Belge Adı</th>
                        <th>Sayfa / PDF</th>
                        <th>Durum</th>
                        <th style="text-align: right;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $doc)
                        @php $firstPage = $doc->pages[0]['src'] ?? null; @endphp
                        <tr>
                            <td><strong>#{{ $doc->sort_order }}</strong></td>
                            <td>
                                @if ($firstPage)
                                    @php $rel = \App\Services\SiteSourceResolver::assetRelativePath($firstPage) ?? $firstPage; @endphp
                                    <img src="{{ asset($rel) }}" alt="{{ $doc->title }}" style="width: 48px; height: 64px; object-fit: cover; border-radius: 4px; border: 1px solid var(--adm-border);">
                                @else
                                    <span class="adm-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $doc->title }}</strong>
                                <div class="adm-muted" style="font-size: 0.8rem;">{{ $doc->subtitle }}</div>
                            </td>
                            <td>
                                <span class="adm-badge">{{ count($doc->pages ?? []) }} Sayfa</span>
                                @if ($doc->pdf_path)
                                    <span class="adm-badge adm-badge-success">PDF Var</span>
                                @endif
                            </td>
                            <td>
                                <span class="adm-badge {{ $doc->is_active ? 'adm-badge-success' : '' }}">
                                    {{ $doc->is_active ? 'Yayında' : 'Gizli' }}
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('admin.documents.edit', $doc) }}" class="adm-btn adm-btn-accent adm-btn-sm">Düzenle</a>
                                <form action="{{ route('admin.documents.destroy', $doc) }}" method="POST" style="display: inline;" onsubmit="return confirm('Bu belge çöp kutusuna taşınsın mı?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="adm-muted">Henüz belge kaydı yok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($trashed->isNotEmpty())
        <div class="adm-card">
            <div class="adm-card-head">
                <h2>Çöp Kutusu (Geri Alınabilir Belgeler)</h2>
            </div>
            <div class="adm-table-wrap">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Belge Adı</th>
                            <th>Silinme Tarihi</th>
                            <th style="text-align: right;">İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($trashed as $item)
                            <tr>
                                <td><strong>{{ $item->title }}</strong></td>
                                <td class="adm-muted">{{ $item->deleted_at?->format('d.m.Y H:i') }}</td>
                                <td style="text-align: right;">
                                    <form action="{{ route('admin.documents.restore', $item->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-accent adm-btn-sm">Geri Yükle</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
