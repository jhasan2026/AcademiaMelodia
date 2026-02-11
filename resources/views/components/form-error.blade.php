@props(['name'])

@error($name)
<div role="alert" class="py-4">
    <div class="
        flex items-center gap-3
        bg-gradient-to-r from-red-900 to-red-700
        text-white text-sm font-medium
        px-5 py-3
        rounded-xl
        shadow-lg shadow-red-950/40
        animate-in fade-in slide-in-from-top-1
    ">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-red-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01M12 3l9 16H3l9-16z" />
        </svg>

        <span>{{ $message }}</span>
    </div>
</div>
@enderror
