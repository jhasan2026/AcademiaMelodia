<textarea {{ $attributes->merge([
    "class" => "w-full
    bg-white
    rounded-xl
    border border-gray-300
    p-4
    text-sm text-gray-800
    shadow-sm
    placeholder-gray-400
    resize-y
    transition-all duration-300 ease-out
    focus:outline-none
    focus:border-indigo-500
    focus:ring-2 focus:ring-indigo-400/30
    hover:border-gray-400"
]) }}>
    {{ $slot }}
</textarea>
