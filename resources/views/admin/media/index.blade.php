@extends('admin.layouts.app')

@section('title', 'Medya Kütüphanesi')
@section('page_title', 'Medya Kütüphanesi (Fotoğraf & Video)')

@section('content')
    <div class="adm-card" style="margin-bottom: 24px;">
        <div class="adm-card-head">
            <h2>Yeni Fotoğraf veya Video Yükle</h2>
            <span class="adm-muted" style="font-size: 0.84rem;">Görsel: JPG/PNG/WebP (maks. 8 MB) · Video: MP4/WebM (maks. 50 MB)</span>
        </div>

        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="media_type">Medya Türü *</label>
                    <select id="media_type" name="type" class="adm-input" required>
                        <option value="image" @selected(old('type') === 'image')>Fotoğraf (JPG / PNG / WebP)</option>
                        <option value="video" @selected(old('type') === 'video')>Video (MP4 / WebM)</option>
                    </select>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="media_title">Başlık *</label>
                    <input id="media_title" name="title" type="text" class="adm-input" value="{{ old('title') }}" placeholder="Örn: PTFE Kaplı Silindir Stüdyo" required>
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="media_alt">Alternatif Metin (SEO Alt Text)</label>
                    <input id="media_alt" name="alt_text" type="text" class="adm-input" value="{{ old('alt_text') }}" placeholder="Erişilebilirlik ve SEO açıklaması">
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="media_hint">Kullanım Alanı Notu</label>
                    <input id="media_hint" name="usage_hint" type="text" class="adm-input" value="{{ old('usage_hint') }}" placeholder="Örn: Ana Sayfa Hero, Gıda Galerisi">
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label class="adm-label" for="media_file">Dosya Seç *</label>
                    <input id="media_file" name="file" type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" class="adm-input" required>
                </div>
                <div class="adm-field">
                    <label class="adm-label" for="media_poster">Video Kapak Görseli (Yalnızca videolar için isteğe bağlı)</label>
                    <input id="media_poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                </div>
            </div>

            <button type="submit" class="adm-btn adm-btn-accent">Medyayı Yükle</button>
        </form>
    </div>

    <div class="adm-card">
        <div class="adm-card-head" style="flex-wrap: wrap; gap: 12px;">
            <h2>Kayıtlı Medyalar</h2>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <a href="{{ route('admin.media.index', ['filter' => 'all']) }}" class="adm-btn adm-btn-sm {{ $filter === 'all' ? 'adm-btn-accent' : 'adm-btn-outline' }}">Tümü ({{ $counts['all'] }})</a>
                <a href="{{ route('admin.media.index', ['filter' => 'image']) }}" class="adm-btn adm-btn-sm {{ $filter === 'image' ? 'adm-btn-accent' : 'adm-btn-outline' }}">Fotoğraflar ({{ $counts['image'] }})</a>
                <a href="{{ route('admin.media.index', ['filter' => 'video']) }}" class="adm-btn adm-btn-sm {{ $filter === 'video' ? 'adm-btn-accent' : 'adm-btn-outline' }}">Videolar ({{ $counts['video'] }})</a>
                <a href="{{ route('admin.media.index', ['filter' => 'unused']) }}" class="adm-btn adm-btn-sm {{ $filter === 'unused' ? 'adm-btn-accent' : 'adm-btn-outline' }}">Kullanılmayanlar</a>
                <a href="{{ route('admin.media.index', ['filter' => 'trash']) }}" class="adm-btn adm-btn-sm {{ $filter === 'trash' ? 'adm-btn-accent' : 'adm-btn-outline' }}">Çöp Kutusu ({{ $counts['trash'] }})</a>
            </div>
        </div>

        @if ($assets->isEmpty())
            <p class="adm-muted">Bu filtrede gösterilecek medya kaydı bulunmuyor.</p>
        @else
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 20px;">
                @foreach ($assets as $asset)
                    @php $usages = $usageMap[$asset->file_path] ?? []; @endphp
                    <div style="border: 1px solid var(--adm-border); border-radius: 8px; overflow: hidden; background: #fff; display: flex; flex-direction: column;">
                        <div style="aspect-ratio: 16 / 10; background: #173B63; position: relative; overflow: hidden;">
                            @if ($asset->type === 'video')
                                <video src="{{ $asset->url() }}" @if($asset->posterUrl()) poster="{{ $asset->posterUrl() }}" @endif controls muted playsinline preload="metadata" style="width: 100%; height: 100%; object-fit: cover; display: block;"></video>
                            @else
                                <img src="{{ $asset->url() }}" alt="{{ $asset->alt_text ?: $asset->title }}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            @endif
                            <span class="adm-badge" style="position: absolute; top: 8px; left: 8px; background: rgba(23,59,99,0.9); color: #fff;">
                                {{ $asset->type === 'video' ? 'VIDEO' : 'FOTOĞRAF' }} · {{ $asset->formattedSize() }}
                            </span>
                        </div>

                        <div style="padding: 14px; display: flex; flex-direction: column; gap: 10px; flex: 1;">
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                @if ($usages !== [])
                                    @foreach ($usages as $place)
                                        <span class="adm-badge adm-badge-success" style="font-size: 0.72rem;">{{ $place }}</span>
                                    @endforeach
                                @else
                                    <span class="adm-badge" style="font-size: 0.72rem; background: #fef3c7; color: #92400e;">Kullanılmıyor</span>
                                @endif
                            </div>

                            @if ($filter === 'trash')
                                <strong>{{ $asset->title }}</strong>
                                <div style="display: flex; gap: 8px; margin-top: auto;">
                                    <form action="{{ route('admin.media.restore', $asset->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-accent adm-btn-sm">Geri Al</button>
                                    </form>
                                    <form action="{{ route('admin.media.force-destroy', $asset->id) }}" method="POST" onsubmit="return confirm('Bu dosya kalıcı olarak silinsin mi?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Kalıcı Sil</button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ route('admin.media.update', $asset) }}" method="POST" enctype="multipart/form-data" style="display: grid; gap: 8px;">
                                    @csrf
                                    @method('PUT')
                                    <input name="title" type="text" class="adm-input" value="{{ $asset->title }}" required placeholder="Başlık" style="padding: 7px 10px; font-size: 0.86rem;">
                                    <input name="alt_text" type="text" class="adm-input" value="{{ $asset->alt_text }}" placeholder="Alt metin" style="padding: 7px 10px; font-size: 0.82rem;">
                                    <input name="file" type="file" class="adm-input" accept="{{ $asset->type === 'video' ? 'video/mp4,video/webm' : 'image/jpeg,image/png,image/webp' }}" style="padding: 5px 8px; font-size: 0.78rem;">
                                    <div style="display: flex; gap: 8px; justify-content: space-between; margin-top: 4px;">
                                        <button type="submit" class="adm-btn adm-btn-accent adm-btn-sm">Güncelle</button>
                                        <a href="{{ $asset->url() }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">Aç</a>
                                    </div>
                                </form>

                                <form action="{{ route('admin.media.destroy', $asset) }}" method="POST" onsubmit="return confirm('Bu medya kaydı çöp kutusuna taşınsın mı?');" style="margin-top: 4px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm" style="width: 100%;">Çöp Kutusuna Taşı</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
