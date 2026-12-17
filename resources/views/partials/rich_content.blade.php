@php
    $rawHtml = $html ?? '';
    $hasCustomSurface = !empty($rawHtml) && (
        str_contains($rawHtml, '<style') ||
        str_contains($rawHtml, '--surface') ||
        str_contains($rawHtml, 'background-color') ||
        str_contains($rawHtml, 'background:')
    );
@endphp

@if($hasCustomSurface)
    <div class="max-w-none leading-relaxed text-slate-800 rounded-xl overflow-hidden bg-[#f8fafc] p-5 sm:p-8 {{ $lightClass ?? '' }}">
        {!! $rawHtml !!}
    </div>
@else
    <div class="prose prose-invert prose-amber max-w-none text-gray-300 leading-relaxed {{ $darkClass ?? '' }}">
        {!! $rawHtml !!}
    </div>
@endif
