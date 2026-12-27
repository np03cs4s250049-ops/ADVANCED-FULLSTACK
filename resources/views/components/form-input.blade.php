@props(['name','label','type'=>'text','value'=>null])
<div class="mb-5 space-y-1.5">
    <label class="block text-sm font-medium text-slate-700" for="{{ $name }}">{{ $label }}</label>
    <input class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-200" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" {{ $attributes }} @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @error($name)<p class="text-sm text-red-700" id="{{ $name }}-error">{{ $message }}</p>@enderror
</div>
