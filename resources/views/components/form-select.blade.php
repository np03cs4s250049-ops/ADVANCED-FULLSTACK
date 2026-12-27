@props(['name','label','options','value'=>null])
<div class="mb-5 space-y-1.5">
    <label class="block text-sm font-medium text-slate-700" for="{{ $name }}">{{ $label }}</label>
    <select class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-200" id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>
        @foreach($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) === $option)>{{ $option }}</option>
        @endforeach
    </select>
    @error($name)<p class="text-sm text-red-700">{{ $message }}</p>@enderror
</div>
