@props(['route' => null, 'href' => null, 'label', 'activePattern' => null])

@php
    $url = $href ?? ($route ? route($route) : '#');
    $isActive = $activePattern
        ? request()->routeIs($activePattern)
        : ($route
            ? request()->routeIs($route)
            : str_starts_with(request()->getRequestUri(), parse_url($url, PHP_URL_PATH)));
@endphp

<a href="{{ $url }}"
    class="group flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-all
          {{ $isActive
              ? 'bg-brand-700 dark:bg-brand-800 text-white'
              : 'text-brand-200 hover:bg-brand-800 hover:text-white dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white' }}">
    <svg class="w-4.5 h-4.5 flex-shrink-0 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        {{ $slot }}
    </svg>
    {!! $label !!}
</a>
