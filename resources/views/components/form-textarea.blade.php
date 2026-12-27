@props(['name','label','value'=>null])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="4" {{ $attributes }} @error($name) aria-invalid="true" @enderror>{{ old($name, $value) }}</textarea>
    @error($name)<p class="error">{{ $message }}</p>@enderror
</div>
