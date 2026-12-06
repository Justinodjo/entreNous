@php
    $icons = [
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"></rect><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"></path>',
        'health' => '<path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"></path>',
        'finance' => '<path d="M3 21h18M6 17V10M10 17V7M14 17v-5M18 17V9M4 8l5-4 4 4 7-5"></path>',
        'digital' => '<rect x="3" y="4" width="18" height="13" rx="2"></rect><path d="M8 21h8M10 8l-2 2.5 2 2.5M14 8l2 2.5-2 2.5"></path>',
        'building' => '<path d="M3 11l9-7 9 7v10H3z"></path><path d="M9 21v-6h6v6"></path>',
        'agro' => '<path d="M5 20c0-9 6-15 15-16-1 9-7 15-15 16z"></path><path d="M5 20l7-7"></path>',
        'legal' => '<path d="M12 3v18M7 21h10M5 7h14M5 7l-3 7a3 3 0 0 0 6 0zM19 7l-3 7a3 3 0 0 0 6 0z"></path>',
        'culture' => '<path d="M12 3a9 9 0 1 0 0 18c1.5 0 2-1 2-2s-1-1.5-1-2.5S14 15 15 15h2a4 4 0 0 0 4-4c0-4.5-4-8-9-8z"></path><circle cx="7.5" cy="11" r="1"></circle><circle cx="10" cy="7" r="1"></circle><circle cx="15" cy="7.5" r="1"></circle>',
        'communication' => '<path d="M3 10v4h4l6 5V5L7 10z"></path><path d="M17 9a4 4 0 0 1 0 6M19.5 6.5a8 8 0 0 1 0 11"></path>',
        'executive' => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"></path>',
    ];
    $inner = $icons[$icon ?? 'briefcase'] ?? $icons['briefcase'];
@endphp
<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0E1260" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $inner !!}</svg>