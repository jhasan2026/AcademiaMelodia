@props(['active' => false])

<a
    class="{{ $active
        ? 'rounded-xl text-lg font-semibold text-white bg-gradient-to-r from-orange-900 to-orange-700 shadow-md'
        : 'rounded-lg text-base font-medium text-gray-700 hover:text-white hover:bg-gradient-to-r hover:from-amber-600 hover:to-amber-500 hover:shadow-md'
    }}
    px-4 py-2
    transition-all duration-300 ease-out"
    {{ $attributes }}
>
    {{ $slot }}
</a>
