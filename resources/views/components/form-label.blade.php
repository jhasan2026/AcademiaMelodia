<label {{ $attributes->merge([
    "class" => "block
    text-sm font-semibold tracking-wide
    text-gray-500
    mb-1
    transition-colors duration-200
    group-focus-within:text-indigo-600"
]) }}>
    {{ $slot }}
</label>
