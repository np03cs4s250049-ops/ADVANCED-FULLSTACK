<x-form-input name="name" label="Name" :value="$course->name" />
<x-form-textarea name="description" label="Description" :value="$course->description" />
<x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" />
<x-form-input name="fee" label="Fee (Rs.)" type="number" min="0" step="0.01" :value="$course->fee" />
<x-form-select name="difficulty" label="Difficulty" :options="['Easy','Medium','Hard']" :value="$course->difficulty" />
<div class="mb-5 space-y-1.5"><input type="hidden" name="is_active" value="0"><label class="flex items-center gap-2 text-sm font-medium text-slate-800"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active ?? true))> Active course</label></div>
