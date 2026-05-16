@csrf
<div class="grid gap-4 md:grid-cols-2">
    <label class="block">
        <span class="form-label">رقم تسلسلي</span>
        <input class="form-input" name="serial_number" value="{{ old('serial_number', $project->serial_number) }}" required>
    </label>
    <label class="block">
        <span class="form-label">اسم المشروع</span>
        <input class="form-input" name="project_name" value="{{ old('project_name', $project->project_name) }}" required>
    </label>
    <label class="block">
        <span class="form-label">الجهة المستلمة</span>
        <input class="form-input" name="receiving_entity" value="{{ old('receiving_entity', $project->receiving_entity) }}" required>
    </label>
    <label class="block">
        <span class="form-label">القيمة</span>
        <input class="form-input" type="number" step="0.01" min="0" name="value" value="{{ old('value', $project->value) }}" required>
    </label>
    <label class="block">
        <span class="form-label">تاريخ البدء</span>
        <input class="form-input" type="date" name="start_date" value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}" required>
    </label>
    <label class="block">
        <span class="form-label">تاريخ الانتهاء</span>
        <input class="form-input" type="date" name="end_date" value="{{ old('end_date', optional($project->end_date)->format('Y-m-d')) }}" required>
    </label>
</div>

<label class="mt-4 block">
    <span class="form-label">تفاصيل</span>
    <textarea class="form-input min-h-28" name="details">{{ old('details', $project->details) }}</textarea>
</label>

<label class="mt-4 block">
    <span class="form-label">ملاحظات المبرمج عن المشروع</span>
    <textarea class="form-input min-h-28" name="programmer_notes">{{ old('programmer_notes', $project->programmer_notes) }}</textarea>
</label>

<label class="mt-4 block rounded-md border border-dashed border-zinc-300 bg-zinc-50 p-4">
    <span class="form-label">صور المشروع</span>
    <input class="mt-2 block w-full text-sm text-zinc-700" type="file" name="images[]" accept="image/*" multiple>
    <span class="mt-2 block text-xs text-zinc-500">يتم إنشاء مجلد في C:\Aes-archive باسم المشروع وحفظ الصور داخله.</span>
</label>

<div class="mt-6 flex flex-wrap gap-3">
    <button class="btn-primary">{{ $button }}</button>
    <a href="{{ route('projects.index') }}" class="btn-secondary">رجوع</a>
</div>
