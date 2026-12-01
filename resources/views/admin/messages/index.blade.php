@extends('admin.layouts.app')

@section('title', 'Teklif ve İletişim Başvuruları')
@section('page_title', 'Teklif Talepleri ve İletişim Mesajları')

@section('content')
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px;">
        <p style="margin: 0; color: var(--adm-muted);">"Teklif Al" butonları ve İletişim formundan gelen tüm başvurular burada listelenir.</p>
        <a href="{{ route('contact.index') }}" target="_blank" class="adm-btn adm-btn-outline adm-btn-sm">İletişim Formunu Gör ↗</a>
    </div>

    <div class="adm-card">
        @if ($messages->isNotEmpty())
            <div style="overflow-x: auto;">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Gönderen</th>
                            <th>İletişim</th>
                            <th>Teklif Konusu / Mesaj</th>
                            <th>Durum</th>
                            <th style="text-align: right;">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr>
                                <td>
                                    <strong>{{ $message->name }}</strong>
                                    @if (!empty($message->company))
                                        <div style="font-size: 0.8rem; color: var(--adm-muted);">{{ $message->company }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
                                    @if (!empty($message->phone))
                                        <div style="font-size: 0.8rem; color: var(--adm-muted);"><a href="tel:{{ $message->phone }}">{{ $message->phone }}</a></div>
                                    @endif
                                </td>
                                <td style="max-width: 420px;">
                                    @if (!empty($message->subject) || !empty($message->coating_interest))
                                        <div style="font-weight: 600; font-size: 0.86rem; color: #0f172a; margin-bottom: 3px;">
                                            {{ $message->subject ?: $message->coating_interest }}
                                        </div>
                                    @endif
                                    <div style="font-size: 0.88rem; color: var(--adm-muted);">{{ $message->message }}</div>
                                </td>
                                <td>
                                    <span class="adm-badge {{ $message->is_read ? '' : 'adm-badge-green' }}">
                                        {{ $message->is_read ? 'Okundu' : 'Yeni Başvuru' }}
                                    </span>
                                    <div style="font-size: 0.75rem; color: var(--adm-muted); margin-top: 4px;">{{ $message->created_at?->format('d.m.Y H:i') }}</div>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 6px; flex-wrap: wrap;">
                                        @if (!$message->is_read)
                                            <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="adm-btn adm-btn-outline adm-btn-sm">Okundu</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Mesajı silmek istediğinize emin misiniz?')">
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
            <p style="margin: 0; color: var(--adm-muted);">Henüz gelen teklif talebi veya iletişim mesajı bulunmuyor.</p>
        @endif
    </div>
@endsection
