@extends('admin.layouts.app')

@section('title', 'Hakkımızda — Kurumsal Kimlik Yönetimi')
@section('page_title', 'Hakkımızda — Kurumsal Kimlik Yönetimi')

@section('content')
    @php
        $missionSec = $sections->get('mission');
        $visionSec = $sections->get('vision');

        $missionEyebrow = old('mission_eyebrow', $missionSec?->eyebrow ?: 'KURUMSAL MİSYON');
        $missionTitle = old('mission_title', $settings->mission_title ?: ($missionSec?->title ?: ($defaults['mission_title'] ?? 'Misyonumuz')));
        $missionSubtitle = old('mission_subtitle', $missionSec?->subtitle);
        $missionContent = old('mission_content', $settings->mission_content ?: ($missionSec?->content ?: ($defaults['mission_content'] ?? '')));
        $missionSort = old('mission_sort_order', $missionSec?->sort_order ?? 2);
        $missionImageRaw = $settings->mission_image_path !== null ? $settings->mission_image_path : ($defaults['mission_image_path'] ?? '');
        $missionImage = filled($missionImageRaw) ? \App\Services\SiteSourceResolver::assetRelativePath($missionImageRaw) : null;
        $missionVisible = $settings->mission_visible !== null ? (bool) $settings->mission_visible : true;

        $visionEyebrow = old('vision_eyebrow', $visionSec?->eyebrow ?: 'GELECEK HEDEFLERİMİZ');
        $visionTitle = old('vision_title', $settings->vision_title ?: ($visionSec?->title ?: ($defaults['vision_title'] ?? 'Vizyonumuz')));
        $visionSubtitle = old('vision_subtitle', $visionSec?->subtitle);
        $visionContent = old('vision_content', $settings->vision_content ?: ($visionSec?->content ?: ($defaults['vision_content'] ?? '')));
        $visionSort = old('vision_sort_order', $visionSec?->sort_order ?? 3);
        $visionImageRaw = $settings->vision_image_path !== null ? $settings->vision_image_path : ($defaults['vision_image_path'] ?? '');
        $visionImage = filled($visionImageRaw) ? \App\Services\SiteSourceResolver::assetRelativePath($visionImageRaw) : null;
        $visionVisible = $settings->vision_visible !== null ? (bool) $settings->vision_visible : true;

        $coreOtherKeys = ['about', 'values', 'documents'];
        $customKeys = $sections->keys()->reject(fn (string $k): bool => in_array($k, ['about', 'mission', 'vision', 'values', 'approach', 'documents'], true))->values()->all();
        $otherKeys = array_merge($coreOtherKeys, $customKeys);
        $approachSec = $sections->get('approach');
    @endphp

    <div class="adm-card" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <div>
            <h2 class="adm-card-title" style="margin-bottom: 4px;">Hakkımızda Sayfası — Bağımsız Kurumsal Kimlik Bölümleri</h2>
            <p class="adm-help" style="margin: 0;">
                Her bölüm kendi bağımsız formuna sahiptir: başlık, alt başlık, açıklama, görsel, sıralama ve görünürlük ayrı ayrı yönetilir. Birini kaydetmek diğerini etkilemez.
            </p>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <a href="{{ route('admin.documents.index') }}" class="adm-btn adm-btn-secondary">Belge Görsellerini Yönet</a>
            <a href="{{ route('about') }}" target="_blank" rel="noopener" class="adm-btn adm-btn-primary">Hakkımızda Sayfasını Görüntüle &rarr;</a>
        </div>
    </div>

    {{-- Sıralama ve Hızlı Görünürlük Özeti --}}
    <div class="adm-card">
        <h2 class="adm-card-title" style="margin-bottom: 12px;">Bölüm Sıralaması ve Yayın Durumu</h2>
        <div style="overflow-x: auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Sıra</th>
                        <th>Bölüm</th>
                        <th>Başlık</th>
                        <th>Durum</th>
                        <th style="text-align: right;">Hızlı İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sections as $sec)
                        <tr>
                            <td><strong>#{{ $sec->sort_order }}</strong></td>
                            <td>{{ $sec->label }}</td>
                            <td>{{ $sec->title }}</td>
                            <td>
                                <span class="adm-badge {{ $sec->is_visible ? 'adm-badge-success' : 'adm-badge-muted' }}">
                                    {{ $sec->is_visible ? 'Yayında' : 'Gizli' }}
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="#admin-sec-{{ $sec->key }}" class="adm-btn adm-btn-secondary adm-btn-sm">Düzenle</a>
                                <form method="POST" action="{{ route('admin.about.section.toggle', $sec) }}" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="adm-btn adm-btn-outline adm-btn-sm">
                                        {{ $sec->is_visible ? 'Gizle' : 'Yayınla' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- BAĞIMSIZ MİSYONUMUZ & VİZYONUMUZ KARTLARI --}}
    <div class="adm-grid-2" style="align-items: start; gap: 24px;">
        {{-- 1. BAĞIMSIZ MİSYONUMUZ YÖNETİMİ --}}
        <div class="adm-card" id="admin-sec-mission" style="border-top: 4px solid #173B63;">
            <div id="admin-mission-card" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <h2 class="adm-card-title" style="margin: 0;">Misyonumuz (Bağımsız Bölüm)</h2>
                <span class="adm-badge {{ $missionVisible ? 'adm-badge-success' : 'adm-badge-muted' }}">
                    {{ $missionVisible ? 'Yayında' : 'Gizli' }}
                </span>
            </div>

            @if (session('success_mission'))
                <div class="adm-alert-success" style="margin-bottom: 16px;">{{ session('success_mission') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.about.mission.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label for="mission_eyebrow" class="adm-label">Üst Etiket</label>
                        <input id="mission_eyebrow" name="mission_eyebrow" type="text" class="adm-input" value="{{ $missionEyebrow }}">
                    </div>
                    <div class="adm-field">
                        <label for="mission_sort_order" class="adm-label">Sayfa Sırası</label>
                        <input id="mission_sort_order" name="mission_sort_order" type="number" min="1" max="99" class="adm-input" value="{{ $missionSort }}">
                    </div>
                </div>

                <div class="adm-field">
                    <label for="mission_title" class="adm-label">Misyon Başlığı *</label>
                    <input id="mission_title" name="mission_title" type="text" class="adm-input" value="{{ $missionTitle }}" required>
                </div>

                <div class="adm-field">
                    <label for="mission_subtitle" class="adm-label">Alt Başlık (Opsiyonel)</label>
                    <input id="mission_subtitle" name="mission_subtitle" type="text" class="adm-input" value="{{ $missionSubtitle }}">
                </div>

                <div class="adm-field">
                    <label for="mission_content" class="adm-label">Misyon Açıklaması *</label>
                    <textarea id="mission_content" name="mission_content" rows="6" class="adm-textarea" required>{{ $missionContent }}</textarea>
                    <p class="adm-help">Paragraf ayırmak için boş satır bırakabilirsiniz.</p>
                </div>

                <div class="adm-field">
                    <label for="mission_image" class="adm-label">Misyon Görseli (JPG, PNG, WebP — maks. 8 MB)</label>
                    @if ($missionImage)
                        <div style="margin-bottom: 10px;">
                            <img src="{{ asset($missionImage) }}" alt="{{ $missionTitle }}" style="width: 100%; max-height: 200px; object-fit: cover; border-radius: 8px; border: 1px solid var(--adm-border);">
                        </div>
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem; margin-bottom: 10px; cursor: pointer;">
                            <input type="checkbox" name="remove_mission_image" value="1">
                            Mevcut misyon görselini kaldır
                        </label>
                    @endif
                    <input id="mission_image" name="mission_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                </div>

                <div class="adm-field" style="padding: 12px 14px; background: #F8FAFC; border: 1px solid var(--adm-border); border-radius: 8px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" name="mission_visible" value="1" {{ old('mission_visible', $missionVisible) ? 'checked' : '' }}>
                        <span>Misyonumuz bölümü sitede görünür olsun</span>
                    </label>
                </div>

                <button type="submit" class="adm-btn adm-btn-primary" style="width: 100%;">
                    Misyonumuz Bölümünü Kaydet
                </button>
            </form>
        </div>

        {{-- 2. BAĞIMSIZ VİZYONUMUZ YÖNETİMİ --}}
        <div class="adm-card" id="admin-sec-vision" style="border-top: 4px solid #28618F;">
            <div id="admin-vision-card" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <h2 class="adm-card-title" style="margin: 0;">Vizyonumuz (Bağımsız Bölüm)</h2>
                <span class="adm-badge {{ $visionVisible ? 'adm-badge-success' : 'adm-badge-muted' }}">
                    {{ $visionVisible ? 'Yayında' : 'Gizli' }}
                </span>
            </div>

            @if (session('success_vision'))
                <div class="adm-alert-success" style="margin-bottom: 16px;">{{ session('success_vision') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.about.vision.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="adm-grid-2">
                    <div class="adm-field">
                        <label for="vision_eyebrow" class="adm-label">Üst Etiket</label>
                        <input id="vision_eyebrow" name="vision_eyebrow" type="text" class="adm-input" value="{{ $visionEyebrow }}">
                    </div>
                    <div class="adm-field">
                        <label for="vision_sort_order" class="adm-label">Sayfa Sırası</label>
                        <input id="vision_sort_order" name="vision_sort_order" type="number" min="1" max="99" class="adm-input" value="{{ $visionSort }}">
                    </div>
                </div>

                <div class="adm-field">
                    <label for="vision_title" class="adm-label">Vizyon Başlığı *</label>
                    <input id="vision_title" name="vision_title" type="text" class="adm-input" value="{{ $visionTitle }}" required>
                </div>

                <div class="adm-field">
                    <label for="vision_subtitle" class="adm-label">Alt Başlık (Opsiyonel)</label>
                    <input id="vision_subtitle" name="vision_subtitle" type="text" class="adm-input" value="{{ $visionSubtitle }}">
                </div>

                <div class="adm-field">
                    <label for="vision_content" class="adm-label">Vizyon Açıklaması *</label>
                    <textarea id="vision_content" name="vision_content" rows="6" class="adm-textarea" required>{{ $visionContent }}</textarea>
                    <p class="adm-help">Paragraf ayırmak için boş satır bırakabilirsiniz.</p>
                </div>

                <div class="adm-field">
                    <label for="vision_image" class="adm-label">Vizyon Görseli (JPG, PNG, WebP — maks. 8 MB)</label>
                    @if ($visionImage)
                        <div style="margin-bottom: 10px;">
                            <img src="{{ asset($visionImage) }}" alt="{{ $visionTitle }}" style="width: 100%; max-height: 200px; object-fit: cover; border-radius: 8px; border: 1px solid var(--adm-border);">
                        </div>
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem; margin-bottom: 10px; cursor: pointer;">
                            <input type="checkbox" name="remove_vision_image" value="1">
                            Mevcut vizyon görselini kaldır
                        </label>
                    @endif
                    <input id="vision_image" name="vision_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                </div>

                <div class="adm-field" style="padding: 12px 14px; background: #F8FAFC; border: 1px solid var(--adm-border); border-radius: 8px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" name="vision_visible" value="1" {{ old('vision_visible', $visionVisible) ? 'checked' : '' }}>
                        <span>Vizyonumuz bölümü sitede görünür olsun</span>
                    </label>
                </div>

                <button type="submit" class="adm-btn adm-btn-primary" style="width: 100%;">
                    Vizyonumuz Bölümünü Kaydet
                </button>
            </form>
        </div>
    </div>

    {{-- 5. ÇALIŞMA ANLAYIŞIMIZ (4 Aşamalı Süreç Akışı + Aşama Görselleri) --}}
    @if ($approachSec)
        @php
            $approachSteps = collect($approachSec->items ?? [])->values()->all();
            while (count($approachSteps) < 4) {
                $idx = count($approachSteps) + 1;
                $approachSteps[] = [
                    'number' => sprintf('%02d', $idx),
                    'title' => '',
                    'description' => '',
                    'image' => null,
                ];
            }
        @endphp
        <div class="adm-card" id="admin-sec-approach" style="margin-top: 24px; border-top: 4px solid #173B63;">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px;">
                <div>
                    <h2 class="adm-card-title" style="margin: 0;">5. Çalışma Anlayışımız — 4 Aşamalı Süreç Akışı</h2>
                    <p class="adm-help" style="margin: 4px 0 0;">
                        Bu bölüm hem <strong>Ana Sayfa</strong> hem de <strong>Hakkımızda</strong> sayfasında tek tasarım olarak gösterilir; başlık, açıklama ve 4 aşamanın metinleri ile görselleri buradan yönetilir.
                    </p>
                </div>
                <span class="adm-badge {{ $approachSec->is_visible ? 'adm-badge-success' : 'adm-badge-muted' }}">
                    {{ $approachSec->is_visible ? 'Yayında' : 'Gizli' }}
                </span>
            </div>

            @if (session('success_section_approach'))
                <div class="adm-alert-success" style="margin-bottom: 16px;">{{ session('success_section_approach') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.about.section.update', $approachSec) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="adm-grid-3">
                    <div class="adm-field">
                        <label class="adm-label">Üst Küçük Başlık</label>
                        <input name="eyebrow" type="text" class="adm-input" value="{{ $approachSec->eyebrow }}">
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Ana Başlık *</label>
                        <input name="title" type="text" class="adm-input" value="{{ $approachSec->title }}" required>
                    </div>
                    <div class="adm-field">
                        <label class="adm-label">Hakkımızda Sırası *</label>
                        <input name="sort_order" type="number" min="1" max="99" class="adm-input" value="{{ $approachSec->sort_order }}" required>
                    </div>
                </div>

                <div class="adm-field">
                    <label class="adm-label">Bölüm Açıklaması</label>
                    <textarea name="content" rows="2" class="adm-textarea">{{ $approachSec->content }}</textarea>
                </div>

                <div class="adm-grid-2" style="gap: 18px; margin-top: 10px;">
                    @foreach ($approachSteps as $sIdx => $step)
                        @php
                            $stepNum = $step['number'] ?? sprintf('%02d', $sIdx + 1);
                            $stepImgRaw = $step['image'] ?? null;
                            $stepImgRel = filled($stepImgRaw) ? \App\Services\SiteSourceResolver::assetRelativePath((string) $stepImgRaw) : null;
                        @endphp
                        <div style="border: 1px solid var(--adm-border); border-radius: 10px; padding: 16px; background: #F8FAFC;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                <strong style="color: #173B63;">Aşama {{ sprintf('%02d', $sIdx + 1) }}</strong>
                            </div>

                            <div class="adm-grid-2">
                                <div class="adm-field">
                                    <label class="adm-label">Aşama Numarası</label>
                                    <input name="step_numbers[{{ $sIdx }}]" type="text" class="adm-input" value="{{ $stepNum }}" maxlength="16">
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Aşama Başlığı</label>
                                    <input name="step_titles[{{ $sIdx }}]" type="text" class="adm-input" value="{{ $step['title'] ?? '' }}">
                                </div>
                            </div>

                            <div class="adm-field">
                                <label class="adm-label">Kısa Açıklama</label>
                                <textarea name="step_descriptions[{{ $sIdx }}]" rows="2" class="adm-textarea">{{ $step['description'] ?? '' }}</textarea>
                            </div>

                            <div class="adm-field" style="margin-bottom: 0;">
                                <label class="adm-label">Aşama Görseli (JPG, PNG, WebP)</label>
                                @if ($stepImgRel)
                                    <div style="margin-bottom: 8px;">
                                        <img src="{{ asset($stepImgRel) }}" alt="{{ $step['title'] ?? '' }}" style="width: 100%; height: 130px; object-fit: cover; border-radius: 6px; border: 1px solid var(--adm-border);">
                                    </div>
                                    <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.84rem; margin-bottom: 8px; cursor: pointer;">
                                        <input type="checkbox" name="step_remove_images[{{ $sIdx }}]" value="1">
                                        Bu aşamanın görselini kaldır
                                    </label>
                                @endif
                                <input name="step_images[{{ $sIdx }}]" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="adm-field" style="margin-top: 16px; padding: 12px 14px; background: #F8FAFC; border: 1px solid var(--adm-border); border-radius: 8px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" name="is_visible" value="1" {{ $approachSec->is_visible ? 'checked' : '' }}>
                        <span>Çalışma Anlayışımız bölümü sitede görünür olsun</span>
                    </label>
                    <button type="submit" class="adm-btn adm-btn-primary">
                        Çalışma Anlayışımız Bölümünü Kaydet
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- DİĞER KURUMSAL KİMLİK BÖLÜMLERİ (HAKKIMIZDA, DEĞERLERİMİZ, BELGELERİMİZ, ÖZEL BÖLÜMLER) --}}
    <div class="adm-grid-2" style="align-items: start; gap: 24px; margin-top: 24px;">
        @foreach ($otherKeys as $secKey)
            @php
                $sec = $sections->get($secKey);
                if (! $sec) {
                    continue;
                }
                $secImg = filled($sec->image_path) ? \App\Services\SiteSourceResolver::assetRelativePath($sec->image_path) : null;
                $itemsLines = collect($sec->items ?? [])->map(function (array $item): string {
                    $left = $item['title'] ?? ($item['label'] ?? '');
                    $right = $item['description'] ?? ($item['value'] ?? '');

                    return trim($left . ' | ' . $right);
                })->implode("\n");
            @endphp
            <div class="adm-card" id="admin-sec-{{ $sec->key }}" style="border-top: 4px solid #6F9FC5;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                    <h2 class="adm-card-title" style="margin: 0;">{{ $sec->label }}</h2>
                    <span class="adm-badge {{ $sec->is_visible ? 'adm-badge-success' : 'adm-badge-muted' }}">
                        {{ $sec->is_visible ? 'Yayında' : 'Gizli' }}
                    </span>
                </div>

                @if (session('success_section_' . $sec->key))
                    <div class="adm-alert-success" style="margin-bottom: 16px;">{{ session('success_section_' . $sec->key) }}</div>
                @endif

                <form method="POST" action="{{ route('admin.about.section.update', $sec) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="adm-grid-2">
                        <div class="adm-field">
                            <label class="adm-label">Üst Etiket</label>
                            <input name="eyebrow" type="text" class="adm-input" value="{{ $sec->eyebrow }}">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Sayfa Sırası *</label>
                            <input name="sort_order" type="number" min="1" max="99" class="adm-input" value="{{ $sec->sort_order }}" required>
                        </div>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Bölüm Başlığı *</label>
                        <input name="title" type="text" class="adm-input" value="{{ $sec->title }}" required>
                    </div>

                    <div class="adm-field">
                        <label class="adm-label">Alt Başlık</label>
                        <input name="subtitle" type="text" class="adm-input" value="{{ $sec->subtitle }}">
                    </div>

                    @if ($sec->key !== 'documents')
                        <div class="adm-field">
                            <label class="adm-label">Açıklama Metni</label>
                            <textarea name="content" rows="4" class="adm-textarea">{{ $sec->content }}</textarea>
                        </div>
                    @endif

                    @if (in_array($sec->key, ['values', 'approach', 'about'], true) || ! in_array($sec->key, ['about', 'mission', 'vision', 'values', 'approach', 'documents'], true))
                        <div class="adm-field">
                            <label class="adm-label">
                                {{ $sec->key === 'values' ? 'Değer Maddeleri' : ($sec->key === 'approach' ? 'Süreç Adımları' : ($sec->key === 'about' ? 'Özet Bilgi Satırları' : 'Alt Maddeler (Opsiyonel)')) }}
                                (Her satır: <code>Başlık | Açıklama</code>)
                            </label>
                            <textarea name="items_text" rows="5" class="adm-textarea">{{ $itemsLines }}</textarea>
                        </div>
                    @endif

                    @if ($sec->key !== 'documents')
                        <div class="adm-field">
                            <label class="adm-label">Bölüm Görseli (Opsiyonel — JPG, PNG, WebP)</label>
                            @if ($secImg)
                                <div style="margin-bottom: 10px;">
                                    <img src="{{ asset($secImg) }}" alt="{{ $sec->title }}" style="width: 100%; max-height: 170px; object-fit: cover; border-radius: 8px; border: 1px solid var(--adm-border);">
                                </div>
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem; margin-bottom: 8px; cursor: pointer;">
                                    <input type="checkbox" name="remove_image" value="1">
                                    Görseli kaldır
                                </label>
                            @endif
                            <input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                        </div>
                    @else
                        <p class="adm-help" style="margin-bottom: 14px;">
                            Belge görselleri ve PDF dosyaları <a href="{{ route('admin.documents.index') }}"><strong>Belgeler &amp; Analiz Raporları</strong></a> menüsünden yönetilir. Buradan bölümün Hakkımızda sayfasındaki sırasını ve görünürlüğünü kontrol edebilirsiniz.
                        </p>
                    @endif

                    <div class="adm-field" style="padding: 10px 14px; background: #F8FAFC; border: 1px solid var(--adm-border); border-radius: 8px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600;">
                            <input type="checkbox" name="is_visible" value="1" {{ $sec->is_visible ? 'checked' : '' }}>
                            <span>Bu bölüm sitede görünür olsun</span>
                        </label>
                    </div>

                    <button type="submit" class="adm-btn adm-btn-primary" style="width: 100%;">
                        {{ $sec->label }} Kaydet
                    </button>
                </form>

                @if (! in_array($sec->key, ['about', 'mission', 'vision', 'values', 'approach', 'documents'], true))
                    <form method="POST" action="{{ route('admin.about.section.destroy', $sec) }}" style="margin-top: 10px;" onsubmit="return confirm('Bu özel kurumsal bölümü silmek istediğinize emin misiniz?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="adm-btn adm-btn-danger" style="width: 100%;">
                            Bölümü Sil
                        </button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>

    {{-- YENİ ÖZEL KURUMSAL BÖLÜM EKLE --}}
    <div class="adm-card" id="admin-sec-create" style="margin-top: 24px; border-top: 4px solid #173B63;">
        <h2 class="adm-card-title" style="margin-bottom: 6px;">+ Yeni Kurumsal Bölüm Ekle</h2>
        <p class="adm-help" style="margin-bottom: 16px;">
            Hakkımızda sayfasına yeni bir kurumsal alan (ör. Kalite Politikamız, Tarihçemiz, Sürdürülebilirlik) ekleyebilir, sırasını ve görselini belirleyebilirsiniz.
        </p>

        <form method="POST" action="{{ route('admin.about.section.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="adm-grid-3">
                <div class="adm-field">
                    <label for="new_eyebrow" class="adm-label">Üst Etiket</label>
                    <input id="new_eyebrow" name="eyebrow" type="text" class="adm-input" placeholder="KURUMSAL">
                </div>
                <div class="adm-field">
                    <label for="new_title" class="adm-label">Bölüm Başlığı *</label>
                    <input id="new_title" name="title" type="text" class="adm-input" placeholder="Örn: Kalite Politikamız" required>
                </div>
                <div class="adm-field">
                    <label for="new_sort_order" class="adm-label">Sayfa Sırası *</label>
                    <input id="new_sort_order" name="sort_order" type="number" min="1" max="99" class="adm-input" value="{{ ($sections->max('sort_order') ?? 6) + 1 }}" required>
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="new_subtitle" class="adm-label">Alt Başlık (Opsiyonel)</label>
                    <input id="new_subtitle" name="subtitle" type="text" class="adm-input">
                </div>
                <div class="adm-field">
                    <label for="new_image" class="adm-label">Görsel (Opsiyonel — JPG, PNG, WebP)</label>
                    <input id="new_image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                </div>
            </div>

            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="new_content" class="adm-label">Açıklama Metni</label>
                    <textarea id="new_content" name="content" rows="4" class="adm-textarea" placeholder="Bölüm açıklama metnini yazın..."></textarea>
                </div>
                <div class="adm-field">
                    <label for="new_items_text" class="adm-label">Alt Maddeler (Opsiyonel — Her satır: <code>Başlık | Açıklama</code>)</label>
                    <textarea id="new_items_text" name="items_text" rows="4" class="adm-textarea" placeholder="Madde 1 | Açıklaması"></textarea>
                </div>
            </div>

            <div class="adm-field" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600;">
                    <input type="checkbox" name="is_visible" value="1" checked>
                    <span>Eklenir eklenmez sitede görünür olsun</span>
                </label>
                <button type="submit" class="adm-btn adm-btn-primary">Yeni Bölümü Ekle</button>
            </div>
        </form>
    </div>
@endsection
