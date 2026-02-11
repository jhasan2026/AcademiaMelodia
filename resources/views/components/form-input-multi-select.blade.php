<select
    {{ $attributes->merge([
        'class' => 'w-full mt-2
        bg-white
        rounded-xl
        border border-gray-300
        px-4 py-2
        text-base text-gray-800
        shadow-sm
        transition-all duration-300 ease-out
        focus:outline-none
        focus:border-indigo-500
        focus:ring-2 focus:ring-indigo-400/30
        hover:border-gray-400
        cursor-pointer'
    ]) }}
    aria-label="Default select example"
>
    {{ $slot }}
</select>
