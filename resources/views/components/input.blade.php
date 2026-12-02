@props(['name', 'label', 'type' => 'text', 'placeholder' => null, 'required' => true, 'rows' => 4, 'hint' => null, 'value' => null, 'autocomplete' => null])
<label {{ $attributes->class(['field']) }}>
    {{ $label }}
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" rows="{{ $rows }}" class="input input--area" @required($required)>{{ old($name, $value) }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" class="input"
               @if ($placeholder) placeholder="{{ $placeholder }}" @endif
               @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               @required($required)>
    @endif
    @if ($hint)<span class="field__hint">{{ $hint }}</span>@endif
    @error($name)<span class="field__error" role="alert">{{ $message }}</span>@enderror
</label>
