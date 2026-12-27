@props(['action'])
<form method="POST" action="{{ $action }}" class="inline-flex" onsubmit="return confirm('Delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex min-h-9 items-center justify-center rounded-md bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 cursor-pointer hover:bg-red-100">Delete</button>
</form>
