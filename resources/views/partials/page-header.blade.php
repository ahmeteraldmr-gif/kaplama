<section class="page-header">
    <div class="container page-header-inner">
        <div class="breadcrumb">
            <a href="{{ route('home') }}">Ana Sayfa</a>
            <span>/</span>
            @if (!empty($parentLabel) && !empty($parentUrl))
                <a href="{{ $parentUrl }}">{{ $parentLabel }}</a>
                <span>/</span>
            @endif
            <span style="color: #f8fafc;">{{ $breadcrumb ?? $title }}</span>
        </div>
        <h1 class="page-title">{{ $title }}</h1>
        @if (!empty($subtitle))
            <p class="page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>
</section>
