@php
    /**
     * Inline SVG icons (Tabler Icons — MIT license).
     * Usage: @include('pdf._icon', ['name' => 'heart', 'size' => '6mm'])
     */
    $size = $size ?? '6mm';
    $stroke = $stroke ?? '#2DAAA3';
    $sw = 'stroke="'.$stroke.'" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"';
@endphp
@switch($name ?? '')
    @case('user')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/></svg>
        @break
    @case('id')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M15 8h3M15 12h3M7 16h10"/></svg>
        @break
    @case('calendar')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M16 3v4M8 3v4M4 11h16"/></svg>
        @break
    @case('phone')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
        @break
    @case('map')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M12 21s-7-7.5-7-12a7 7 0 0 1 14 0c0 4.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>
        @break
    @case('briefcase')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/></svg>
        @break
    @case('flag')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M5 21V4M5 4h11l-2 4 2 4H5"/></svg>
        @break
    @case('shield')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M12 3l8 3v6c0 4.5-3.5 8.5-8 9-4.5-.5-8-4.5-8-9V6z"/></svg>
        @break
    @case('users')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20v-1a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v1M15 15h2a3 3 0 0 1 3 3v2"/></svg>
        @break

    @case('heartbeat')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M3 12h4l2-5 3 10 2-5h7"/></svg>
        @break
    @case('thermometer')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M10 13V5a2 2 0 0 1 4 0v8a4 4 0 1 1-4 0z"/><circle cx="12" cy="17" r="1" fill="{{ $stroke }}"/></svg>
        @break
    @case('gauge')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M4 18a8 8 0 1 1 16 0"/><path d="M12 18l4-6"/><circle cx="12" cy="18" r="1" fill="{{ $stroke }}"/></svg>
        @break
    @case('lungs')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M12 3v14M6 20c-2 0-3-1-3-3V11c0-2 2-5 4-5 1 0 2 1 2 3v8c0 2-1 3-3 3zM18 20c2 0 3-1 3-3V11c0-2-2-5-4-5-1 0-2 1-2 3v8c0 2 1 3 3 3z"/></svg>
        @break
    @case('scale')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 8h6M12 8v4"/></svg>
        @break
    @case('ruler')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M3 17L17 3l4 4L7 21z"/><path d="M7 11l2 2M10 8l2 2M13 5l2 2M4 14l2 2"/></svg>
        @break

    {{-- Lab group icons --}}
    @case('droplet')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M12 3s7 8 7 12a7 7 0 1 1-14 0c0-4 7-12 7-12z"/></svg>
        @break
    @case('droplets')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M8 3s5 6 5 9a5 5 0 1 1-10 0c0-3 5-9 5-9zM17 10s4 5 4 8a4 4 0 1 1-8 0c0-3 4-8 4-8z"/></svg>
        @break
    @case('sugar')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><rect x="5" y="10" width="14" height="8" rx="1"/><path d="M8 10V7a4 4 0 1 1 8 0v3M9 14h.01M12 14h.01M15 14h.01"/></svg>
        @break
    @case('liver')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M3 9c0-3 3-5 7-5s11 2 11 6-3 10-9 10S3 15 3 9z"/><path d="M14 10l-3 3M10 13h4"/></svg>
        @break
    @case('kidney')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M8 3c-3 0-5 3-5 7s2 11 6 11c2 0 3-2 3-4s-1-3-1-5 1-3 3-3 4 1 4-2-3-4-6-4z"/></svg>
        @break
    @case('salt')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M7 21l10-0M8 21l-1-8h10l-1 8M9 13V9a3 3 0 1 1 6 0v4"/></svg>
        @break
    @case('atom')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><circle cx="12" cy="12" r="2"/><ellipse cx="12" cy="12" rx="10" ry="4"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"/></svg>
        @break
    @case('magnet')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M4 11V6a3 3 0 0 1 6 0v8a2 2 0 0 0 4 0V6a3 3 0 0 1 6 0v5M4 11h6M14 11h6"/></svg>
        @break
    @case('heart')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M12 21s-7-5-7-11a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 6-7 11-7 11z"/></svg>
        @break
    @case('bone')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M7 5a2 2 0 1 0-2 2 2 2 0 0 0 0 2 2 2 0 1 0 2 2l10 10a2 2 0 1 0 2-2 2 2 0 0 0 0-2 2 2 0 1 0-2-2z"/></svg>
        @break
    @case('flame')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M12 3s4 4 4 9a4 4 0 1 1-8 0c0-2 1-3 2-4 0 2 2 3 2 3s0-5 0-8z"/></svg>
        @break

    @case('stethoscope')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M6 4v6a4 4 0 0 0 8 0V4M10 14v2a4 4 0 1 0 8 0v-2"/><circle cx="18" cy="12" r="2"/></svg>
        @break
    @case('clipboard')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><rect x="6" y="4" width="12" height="17" rx="2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="M9 12l2 2 4-4"/></svg>
        @break
    @case('pill')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><rect x="2" y="9" width="20" height="6" rx="3" transform="rotate(-45 12 12)"/><path d="M8.5 8.5l7 7"/></svg>
        @break
    @case('note')
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><path d="M5 3h10l4 4v14H5z"/><path d="M15 3v4h4M8 12h8M8 16h5"/></svg>
        @break

    @default
        <svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" {!! $sw !!}><circle cx="12" cy="12" r="9"/></svg>
@endswitch
