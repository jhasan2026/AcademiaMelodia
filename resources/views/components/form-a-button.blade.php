<a {{ $attributes->merge([
    'class' => view('components.ui.button-classes')->render()
]) }}>
    {{ $slot }}
</a>
