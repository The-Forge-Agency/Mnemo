@props(['name'])

<svg {{ $attributes->merge(['class' => 'size-4']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('arrow-right')
            <path d="M5 12h14" /><path d="M12 5l7 7-7 7" />
            @break
        @case('github')
            <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.4 3.4 0 0 0-.94-2.6c3.14-.35 6.44-1.54 6.44-7A5.4 5.4 0 0 0 20 4.77 5 5 0 0 0 19.91 1S18.73.65 16 2.48a13.4 13.4 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5 5 0 0 0 5 4.77a5.4 5.4 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.4 3.4 0 0 0 9 18.13V22" />
            @break
        @case('coffee')
            <path d="M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4Z" /><path d="M6 1v3M10 1v3M14 1v3" />
            @break
        @case('copy')
            <rect x="9" y="9" width="13" height="13" rx="2" /><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
            @break
        @case('check')
            <path d="M20 6 9 17l-5-5" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="7" /><path d="m21 21-4.3-4.3" />
            @break
        @case('edit')
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" /><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4Z" />
            @break
        @case('trash')
            <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m2 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
            @break
        @case('info')
            <path d="M12 16v-4M12 8h.01" /><circle cx="12" cy="12" r="10" />
            @break
        @case('graph')
            <circle cx="6" cy="6" r="2.5" /><circle cx="18" cy="6" r="2.5" /><circle cx="12" cy="18" r="2.5" /><path d="M7.5 7.5 11 16m6-8.5L13 16" />
            @break
        @case('lines')
            <path d="M4 7h16M4 12h16M4 17h10" />
            @break
        @case('board')
            <rect x="3" y="4" width="18" height="16" rx="2" /><path d="M3 9h18M8 4v16" />
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16" />
            @break
        @case('x')
            <path d="M18 6 6 18M6 6l12 12" />
            @break
        @case('logout')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><path d="M16 17l5-5-5-5M21 12H9" />
            @break
        @case('refresh')
            <path d="M21 12a9 9 0 1 1-2.64-6.36" /><path d="M21 3v6h-6" />
            @break
        @case('dots')
            <circle cx="12" cy="5" r="1" fill="currentColor" /><circle cx="12" cy="12" r="1" fill="currentColor" /><circle cx="12" cy="19" r="1" fill="currentColor" />
            @break
        @case('brain')
            <circle cx="12" cy="7" r="3" /><circle cx="5" cy="16" r="2.5" /><circle cx="19" cy="16" r="2.5" /><path d="M10 9.5 6.5 14m7.5-4.5 3.5 4.5M7.5 16.5h9" />
            @break
    @endswitch
</svg>
