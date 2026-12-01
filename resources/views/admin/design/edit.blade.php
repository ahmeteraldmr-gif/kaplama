@extends('admin.layouts.app')

@section('title', 'Tasarım Ayarları')
@section('page_title', 'Tasarım Ayarları — Dinamik Tema & Renk Paleti')

@section('content')
    <div class="adm-card">
        <h2 class="adm-card-title">Hazır Renk Paletleri (Tek Tıkla Uygula)</h2>
        <div class="preset-grid">
            @foreach ($presets as $key => $preset)
                <div class="preset-card {{ $settings->theme_preset === $key ? 'is-active' : '' }}">
                    <div class="preset-swatches">
                        <span class="preset-swatch" style="background: {{ $preset['color_primary'] }}"></span>
                        <span class="preset-swatch" style="background: {{ $preset['color_secondary'] }}"></span>
                        <span class="preset-swatch" style="background: {{ $preset['color_accent'] }}"></span>
                        <span class="preset-swatch" style="background: {{ $preset['color_background'] }}"></span>
                        <span class="preset-swatch" style="background: {{ $preset['color_text'] }}"></span>
                    </div>
                    <div>
                        <strong style="display: block; font-size: 0.95rem;">{{ $preset['name'] }}</strong>
                        <span style="font-size: 0.78rem; color: var(--adm-muted);">{{ $preset['description'] }}</span>
                    </div>
                    <form action="{{ route('admin.design.preset') }}" method="POST" style="margin-top: auto;">
                        @csrf
                        <input type="hidden" name="preset" value="{{ $key }}">
                        <button type="submit" class="adm-btn adm-btn-sm {{ $settings->theme_preset === $key ? 'adm-btn-accent' : 'adm-btn-outline' }}" style="width: 100%;">
                            {{ $settings->theme_preset === $key ? 'Aktif Palet' : 'Paleti Uygula' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <form action="{{ route('admin.design.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="adm-grid-2">
            <div class="adm-card">
                <h2 class="adm-card-title">Özel Renk Seçiciler</h2>

                @php
                    $colorFields = [
                        'color_primary' => 'Ana Renk (Header / Footer / Koyu Bölümler)',
                        'color_secondary' => 'İkincil Renk (Yüzey Geçişleri)',
                        'color_accent' => 'Vurgu Rengi (Rozetler & Bağlantılar)',
                        'color_background' => 'Genel Arka Plan Rengi',
                        'color_surface' => 'Kart / Yüzey Arka Planı',
                        'color_text' => 'Ana Metin Rengi',
                        'color_text_muted' => 'İkincil Metin Rengi',
                        'color_button' => 'Ana Buton Rengi',
                    ];
                @endphp

                @foreach ($colorFields as $field => $label)
                    @php $val = old($field, $settings->{$field}); @endphp
                    <div class="adm-field">
                        <label for="{{ $field }}" class="adm-label">{{ $label }}</label>
                        <div class="adm-color-row">
                            <input type="color" id="{{ $field }}_picker" value="{{ $val }}" class="adm-color-picker" data-sync-target="{{ $field }}">
                            <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ $val }}" class="adm-input" pattern="^#[0-9A-Fa-f]{6}$" data-preview-var="{{ $field }}" required>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                <div class="adm-card">
                    <h2 class="adm-card-title">Yazı Tipleri, Köşeler ve Tema Modu</h2>

                    <div class="adm-field">
                        <label for="theme_mode" class="adm-label">Site Geneli Tema Modu</label>
                        <select id="theme_mode" name="theme_mode" class="adm-select">
                            <option value="light" {{ old('theme_mode', $settings->theme_mode) === 'light' ? 'selected' : '' }}>Açık Tema (Light)</option>
                            <option value="dark" {{ old('theme_mode', $settings->theme_mode) === 'dark' ? 'selected' : '' }}>Koyu Tema (Dark)</option>
                        </select>
                    </div>

                    <div class="adm-field">
                        <label for="font_heading" class="adm-label">Başlık Yazı Tipi</label>
                        <select id="font_heading" name="font_heading" class="adm-select">
                            @foreach ($fonts as $fontKey => $fontLabel)
                                <option value="{{ $fontKey }}" {{ old('font_heading', $settings->font_heading) === $fontKey ? 'selected' : '' }}>{{ $fontLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="adm-field">
                        <label for="font_body" class="adm-label">Genel Metin Yazı Tipi</label>
                        <select id="font_body" name="font_body" class="adm-select">
                            @foreach ($fonts as $fontKey => $fontLabel)
                                <option value="{{ $fontKey }}" {{ old('font_body', $settings->font_body) === $fontKey ? 'selected' : '' }}>{{ $fontLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="adm-grid-2">
                        <div class="adm-field">
                            <label for="button_radius" class="adm-label">Buton Köşe Yuvarlaklığı (px)</label>
                            <input id="button_radius" name="button_radius" type="number" min="0" max="999" class="adm-input" value="{{ old('button_radius', $settings->button_radius) }}" required>
                        </div>
                        <div class="adm-field">
                            <label for="card_radius" class="adm-label">Kart Köşe Yuvarlaklığı (px)</label>
                            <input id="card_radius" name="card_radius" type="number" min="0" max="48" class="adm-input" value="{{ old('card_radius', $settings->card_radius) }}" required>
                        </div>
                    </div>
                </div>

                <div class="adm-card">
                    <h2 class="adm-card-title">Canlı Önizleme</h2>
                    <div id="design-live-preview" style="padding: 24px; border-radius: {{ $settings->card_radius }}px; background: {{ $settings->color_background }}; border: 1px solid #cbd5e1;">
                        <div style="background: {{ $settings->color_primary }}; color: #ffffff; padding: 14px 18px; border-radius: {{ $settings->card_radius }}px; margin-bottom: 14px;">
                            <strong style="letter-spacing: 0.05em;">{{ $settings->brand_name }}</strong>
                        </div>
                        <div id="preview-surface" style="background: {{ $settings->color_surface }}; padding: 18px; border-radius: {{ $settings->card_radius }}px;">
                            <span id="preview-badge" style="display: inline-block; font-size: 0.75rem; font-weight: 700; color: {{ $settings->color_accent }}; margin-bottom: 6px;">ÖNİZLEME</span>
                            <h3 id="preview-heading" style="margin: 0 0 6px; color: {{ $settings->color_text }};">Kurumsal Tasarım Sistemi</h3>
                            <p id="preview-text" style="margin: 0 0 14px; font-size: 0.9rem; color: {{ $settings->color_text_muted }};">Renk ve köşe yuvarlaklığı değişiklikleri kaydedildiğinde tüm siteye otomatik yansır.</p>
                            <span id="preview-button" style="display: inline-block; padding: 10px 18px; font-weight: 600; font-size: 0.88rem; background: {{ $settings->color_button }}; color: #101820; border-radius: {{ $settings->button_radius }}px;">Örnek Buton</span>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="adm-btn adm-btn-accent">Tasarım Ayarlarını Kaydet</button>
                </div>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const syncPreview = () => {
                const bg = document.getElementById('color_background').value;
                const primary = document.getElementById('color_primary').value;
                const surface = document.getElementById('color_surface').value;
                const accent = document.getElementById('color_accent').value;
                const text = document.getElementById('color_text').value;
                const muted = document.getElementById('color_text_muted').value;
                const button = document.getElementById('color_button').value;
                const btnRad = (document.getElementById('button_radius').value || 8) + 'px';
                const cardRad = (document.getElementById('card_radius').value || 14) + 'px';

                const preview = document.getElementById('design-live-preview');
                const previewSurface = document.getElementById('preview-surface');
                const previewBadge = document.getElementById('preview-badge');
                const previewHeading = document.getElementById('preview-heading');
                const previewText = document.getElementById('preview-text');
                const previewButton = document.getElementById('preview-button');

                preview.style.background = bg;
                preview.style.borderRadius = cardRad;
                preview.firstElementChild.style.background = primary;
                preview.firstElementChild.style.borderRadius = cardRad;
                previewSurface.style.background = surface;
                previewSurface.style.borderRadius = cardRad;
                previewBadge.style.color = accent;
                previewHeading.style.color = text;
                previewText.style.color = muted;
                previewButton.style.background = button;
                previewButton.style.borderRadius = btnRad;
            };

            document.querySelectorAll('[data-sync-target]').forEach((picker) => {
                const target = document.getElementById(picker.getAttribute('data-sync-target'));
                picker.addEventListener('input', () => {
                    target.value = picker.value.toUpperCase();
                    syncPreview();
                });
                target.addEventListener('input', () => {
                    if (/^#[0-9A-Fa-f]{6}$/.test(target.value)) {
                        picker.value = target.value;
                        syncPreview();
                    }
                });
            });

            document.getElementById('button_radius').addEventListener('input', syncPreview);
            document.getElementById('card_radius').addEventListener('input', syncPreview);
        });
    </script>
@endsection
