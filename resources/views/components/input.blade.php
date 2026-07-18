@props([
    'label',
    'name',
    'type' => 'text',
    'placeholder' => ''
])

<div>

    <label>{{ $label }}</label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        placeholder="{{ $placeholder }}">

</div>