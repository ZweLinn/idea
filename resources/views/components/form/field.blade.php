@props(['label', 'name', 'type' => 'text', 'placeholder'])
<div>
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <input
        id="{{$name}}"
        name="{{ $name }}"
        type="{{$type}}"
        class="input mt-2"
        placeholder="{{ $placeholder }}"
        autocomplete="{{$name}}"
        autofocus
        {{ $attributes }}
    >
    @error($name)
        <p class="error mt-1">{{ $message }}</p>
    @enderror
</div>
