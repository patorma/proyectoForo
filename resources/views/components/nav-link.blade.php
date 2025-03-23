@props(['active'])

@php
$classes = ($active ?? false)//cuando el botom esta activo
            ? 'inline-flex uppercase items-center px-1 pt-1 border-b-2 border-blue-600 dark:border-indigo-600  text-sm text-white/90'
            : 'inline-flex uppercase items-center px-1 pt-1 border-b-2 border-transparent  text-sm  text-gray-600 dark:text-gray-400 hover:text-white dark:hover:text-gray-300 hover:border-blue-600 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
