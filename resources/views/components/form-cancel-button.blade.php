<a {{ $attributes->merge([
    "class" => "inline-flex items-center justify-center
    text-white text-lg font-medium
    px-8 py-3
    rounded-xl
    bg-gradient-to-r from-red-900 to-red-600
    shadow-lg shadow-red-950/40
    hover:from-red-800 hover:to-red-500
    hover:shadow-xl hover:shadow-red-950/50
    active:scale-95
    transition-all duration-300 ease-out
    focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 focus:ring-offset-red-950"
]) }}>
    {{ $slot }}
</a>
