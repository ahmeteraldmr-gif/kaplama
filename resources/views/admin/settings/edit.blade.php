@extends('admin.layouts.app')

@section('title', 'Site & İçerik Ayarları')
@section('page_title', 'Site, İçerik, İletişim ve SEO Ayarları')

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="adm-card">
            <h2 class="adm-card-title">Marka, Logo ve Hero Görseli</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="brand_name" class="adm-label">Marka Adı *</label>
                    <input id="brand_name" name="brand_name" type="text" class="adm-input" value="{{ old('brand_name', $settings->brand_name) }}" required>
                </div>
                <div class="adm-field">
                    <label for="site_title" class="adm-label">Site Başlığı *</label>
                    <input id="site_title" name="site_title" type="text" class="adm-input" value="{{ old('site_title', $settings->site_title) }}" required>
                </div>
                <div class="adm-field">
                    <label for="site_tagline" class="adm-label">Alt Başlık (Tagline)</label>
                    <input id="site_tagline" name="site_tagline" type="text" class="adm-input" value="{{ old('site_tagline', $settings->site_tagline) }}">
                </div>
                <div class="adm-field">
                    <label for="site_description" class="adm-label">Genel Site Açıklaması</label>
                    <input id="site_description" name="site_description" type="text" class="adm-input" value="{{ old('site_description', $settings->site_description) }}">
                </div>

                <div class="adm-field">
                    <label for="logo" class="adm-label">Logo Yükle (PNG, JPG, WebP)</label>
                    <input id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    @if (!empty($settings->logo_path))
                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                            <img src="{{ asset('storage/' . $settings->logo_path) }}" alt="Mevcut Logo" style="height: 44px; background: #101820; padding: 6px; border-radius: 6px;">
                            <label style="font-size: 0.84rem; display: inline-flex; align-items: center; gap: 5px;">
                                <input type="checkbox" name="remove_logo" value="1"> Mevcut logoyu kaldır
                            </label>
                        </div>
                    @endif
                </div>

                <div class="adm-field">
                    <label for="hero_image" class="adm-label">Hero Arka Plan Görseli</label>
                    <input id="hero_image" name="hero_image" type="file" accept="image/jpeg,image/png,image/webp" class="adm-input">
                    @if (!empty($settings->hero_image_path))
                        <div style="display: flex; align-items: center; gap: 12px; margin-top: 8px;">
                            <img src="{{ asset('storage/' . $settings->hero_image_path) }}" alt="Hero Görseli" style="height: 52px; width: 92px; object-fit: cover; border-radius: 6px;">
                            <label style="font-size: 0.84rem; display: inline-flex; align-items: center; gap: 5px;">
                                <input type="checkbox" name="remove_hero_image" value="1"> Mevcut görseli kaldır
                            </label>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="adm-card">
            <h2 class="adm-card-title">Ana Sayfa Metinleri</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="hero_eyebrow" class="adm-label">Hero Üst Etiketi</label>
                    <input id="hero_eyebrow" name="hero_eyebrow" type="text" class="adm-input" value="{{ old('hero_eyebrow', $settings->hero_eyebrow) }}">
                </div>
                <div class="adm-field">
                    <label for="hero_cta_text" class="adm-label">Ana İletişim Butonu Metni *</label>
                    <input id="hero_cta_text" name="hero_cta_text" type="text" class="adm-input" value="{{ old('hero_cta_text', $settings->hero_cta_text) }}" required>
                </div>
            </div>
            <div class="adm-field">
                <label for="hero_title" class="adm-label">Hero Ana Başlık *</label>
                <input id="hero_title" name="hero_title" type="text" class="adm-input" value="{{ old('hero_title', $settings->hero_title) }}" required>
            </div>
            <div class="adm-field">
                <label for="hero_subtitle" class="adm-label">Hero Kısa Marka Açıklaması</label>
                <textarea id="hero_subtitle" name="hero_subtitle" rows="2" class="adm-textarea">{{ old('hero_subtitle', $settings->hero_subtitle) }}</textarea>
            </div>

            <div class="adm-grid-2" style="margin-top: 16px;">
                <div class="adm-field">
                    <label for="about_title" class="adm-label">Hakkımızda Başlığı *</label>
                    <input id="about_title" name="about_title" type="text" class="adm-input" value="{{ old('about_title', $settings->about_title) }}" required>
                </div>
                <div class="adm-field">
                    <label for="about_subtitle" class="adm-label">Hakkımızda Alt Başlığı</label>
                    <input id="about_subtitle" name="about_subtitle" type="text" class="adm-input" value="{{ old('about_subtitle', $settings->about_subtitle) }}">
                </div>
            </div>
            <div class="adm-field">
                <label for="about_content" class="adm-label">Hakkımızda / Marka Tanıtımı</label>
                <textarea id="about_content" name="about_content" rows="4" class="adm-textarea">{{ old('about_content', $settings->about_content) }}</textarea>
            </div>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="about_approach_title" class="adm-label">Kurumsal Yaklaşım Başlığı</label>
                    <input id="about_approach_title" name="about_approach_title" type="text" class="adm-input" value="{{ old('about_approach_title', $settings->about_approach_title) }}">
                </div>
                <div class="adm-field">
                    <label for="about_approach_content" class="adm-label">Kurumsal Yaklaşım Metni</label>
                    <textarea id="about_approach_content" name="about_approach_content" rows="3" class="adm-textarea">{{ old('about_approach_content', $settings->about_approach_content) }}</textarea>
                </div>
            </div>

            <div class="adm-grid-2" style="margin-top: 12px;">
                <div class="adm-field">
                    <label for="services_section_title" class="adm-label">Hizmetler Bölüm Başlığı *</label>
                    <input id="services_section_title" name="services_section_title" type="text" class="adm-input" value="{{ old('services_section_title', $settings->services_section_title) }}" required>
                </div>
                <div class="adm-field">
                    <label for="services_section_subtitle" class="adm-label">Hizmetler Bölüm Açıklaması</label>
                    <input id="services_section_subtitle" name="services_section_subtitle" type="text" class="adm-input" value="{{ old('services_section_subtitle', $settings->services_section_subtitle) }}">
                </div>
                <div class="adm-field">
                    <label for="projects_section_title" class="adm-label">Projeler Bölüm Başlığı *</label>
                    <input id="projects_section_title" name="projects_section_title" type="text" class="adm-input" value="{{ old('projects_section_title', $settings->projects_section_title) }}" required>
                </div>
                <div class="adm-field">
                    <label for="projects_section_subtitle" class="adm-label">Projeler Bölüm Açıklaması</label>
                    <input id="projects_section_subtitle" name="projects_section_subtitle" type="text" class="adm-input" value="{{ old('projects_section_subtitle', $settings->projects_section_subtitle) }}">
                </div>
                <div class="adm-field">
                    <label for="why_us_section_title" class="adm-label">Neden Biz? Başlığı *</label>
                    <input id="why_us_section_title" name="why_us_section_title" type="text" class="adm-input" value="{{ old('why_us_section_title', $settings->why_us_section_title) }}" required>
                </div>
                <div class="adm-field">
                    <label for="why_us_section_subtitle" class="adm-label">Neden Biz? Alt Başlığı</label>
                    <input id="why_us_section_subtitle" name="why_us_section_subtitle" type="text" class="adm-input" value="{{ old('why_us_section_subtitle', $settings->why_us_section_subtitle) }}">
                </div>
            </div>

            @php
                $whyItems = $settings->why_us_items ?? [
                    ['title' => 'Kalite', 'description' => ''],
                    ['title' => 'Güven', 'description' => ''],
                    ['title' => 'Profesyonellik', 'description' => ''],
                    ['title' => 'Müşteri Memnuniyeti', 'description' => ''],
                ];
            @endphp
            <div class="adm-grid-2" style="margin-top: 8px;">
                @foreach ($whyItems as $i => $item)
                    <div style="border: 1px solid var(--adm-border); padding: 14px; border-radius: 8px;">
                        <div class="adm-field">
                            <label class="adm-label">Neden Biz Madde {{ $i + 1 }} Başlık</label>
                            <input name="why_us_titles[]" type="text" class="adm-input" value="{{ old('why_us_titles.' . $i, $item['title'] ?? '') }}">
                        </div>
                        <div class="adm-field" style="margin-bottom: 0;">
                            <label class="adm-label">Açıklama</label>
                            <input name="why_us_descriptions[]" type="text" class="adm-input" value="{{ old('why_us_descriptions.' . $i, $item['description'] ?? '') }}">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="adm-card">
            <h2 class="adm-card-title">İletişim Bilgileri & Sosyal Medya</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="phone" class="adm-label">Telefon</label>
                    <input id="phone" name="phone" type="text" class="adm-input" value="{{ old('phone', $settings->phone) }}">
                </div>
                <div class="adm-field">
                    <label for="whatsapp" class="adm-label">WhatsApp Numarası</label>
                    <input id="whatsapp" name="whatsapp" type="text" class="adm-input" value="{{ old('whatsapp', $settings->whatsapp) }}">
                </div>
                <div class="adm-field">
                    <label for="email" class="adm-label">E-Posta</label>
                    <input id="email" name="email" type="email" class="adm-input" value="{{ old('email', $settings->email) }}">
                </div>
                <div class="adm-field">
                    <label for="working_hours" class="adm-label">Çalışma Saatleri</label>
                    <input id="working_hours" name="working_hours" type="text" class="adm-input" value="{{ old('working_hours', $settings->working_hours) }}">
                </div>
                <div class="adm-field">
                    <label for="address" class="adm-label">Adres</label>
                    <textarea id="address" name="address" rows="2" class="adm-textarea">{{ old('address', $settings->address) }}</textarea>
                </div>
                <div class="adm-field">
                    <label for="map_embed_url" class="adm-label">Google Harita Embed URL</label>
                    <input id="map_embed_url" name="map_embed_url" type="url" class="adm-input" value="{{ old('map_embed_url', $settings->map_embed_url) }}" placeholder="https://www.google.com/maps/embed?pb=...">
                </div>
                <div class="adm-field">
                    <label for="social_instagram" class="adm-label">Instagram URL</label>
                    <input id="social_instagram" name="social_instagram" type="url" class="adm-input" value="{{ old('social_instagram', $settings->social_instagram) }}">
                </div>
                <div class="adm-field">
                    <label for="social_linkedin" class="adm-label">LinkedIn URL</label>
                    <input id="social_linkedin" name="social_linkedin" type="url" class="adm-input" value="{{ old('social_linkedin', $settings->social_linkedin) }}">
                </div>
                <div class="adm-field">
                    <label for="social_facebook" class="adm-label">Facebook URL</label>
                    <input id="social_facebook" name="social_facebook" type="url" class="adm-input" value="{{ old('social_facebook', $settings->social_facebook) }}">
                </div>
                <div class="adm-field">
                    <label for="social_youtube" class="adm-label">YouTube URL</label>
                    <input id="social_youtube" name="social_youtube" type="url" class="adm-input" value="{{ old('social_youtube', $settings->social_youtube) }}">
                </div>
            </div>
        </div>

        <div class="adm-card">
            <h2 class="adm-card-title">SEO Başlık ve Açıklamaları</h2>
            <div class="adm-grid-2">
                <div class="adm-field">
                    <label for="seo_home_title" class="adm-label">Ana Sayfa SEO Başlığı</label>
                    <input id="seo_home_title" name="seo_home_title" type="text" class="adm-input" value="{{ old('seo_home_title', $settings->seo_home_title) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_home_description" class="adm-label">Ana Sayfa SEO Açıklaması</label>
                    <input id="seo_home_description" name="seo_home_description" type="text" class="adm-input" value="{{ old('seo_home_description', $settings->seo_home_description) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_services_title" class="adm-label">Hizmetler SEO Başlığı</label>
                    <input id="seo_services_title" name="seo_services_title" type="text" class="adm-input" value="{{ old('seo_services_title', $settings->seo_services_title) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_services_description" class="adm-label">Hizmetler SEO Açıklaması</label>
                    <input id="seo_services_description" name="seo_services_description" type="text" class="adm-input" value="{{ old('seo_services_description', $settings->seo_services_description) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_projects_title" class="adm-label">Projeler SEO Başlığı</label>
                    <input id="seo_projects_title" name="seo_projects_title" type="text" class="adm-input" value="{{ old('seo_projects_title', $settings->seo_projects_title) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_projects_description" class="adm-label">Projeler SEO Açıklaması</label>
                    <input id="seo_projects_description" name="seo_projects_description" type="text" class="adm-input" value="{{ old('seo_projects_description', $settings->seo_projects_description) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_contact_title" class="adm-label">İletişim SEO Başlığı</label>
                    <input id="seo_contact_title" name="seo_contact_title" type="text" class="adm-input" value="{{ old('seo_contact_title', $settings->seo_contact_title) }}">
                </div>
                <div class="adm-field">
                    <label for="seo_contact_description" class="adm-label">İletişim SEO Açıklaması</label>
                    <input id="seo_contact_description" name="seo_contact_description" type="text" class="adm-input" value="{{ old('seo_contact_description', $settings->seo_contact_description) }}">
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end;">
            <button type="submit" class="adm-btn adm-btn-accent">Tüm Ayarları Kaydet</button>
        </div>
    </form>
@endsection
