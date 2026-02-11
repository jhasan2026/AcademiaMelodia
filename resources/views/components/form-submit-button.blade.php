<button
    type="submit"
    {{ $attributes->merge([
        'class' => view('components.ui.button-classes')->render()
    ]) }}
>
    {{ $slot }}
</button>
