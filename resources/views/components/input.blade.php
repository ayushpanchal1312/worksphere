@props([
    'label',
    'name',
    'type' => 'text',
    'placeholder' => ''
])

<div>

    @if($label)
        <label>{{ $label }}</label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        >

</div>