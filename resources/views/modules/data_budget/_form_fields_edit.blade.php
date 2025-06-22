<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Judul</label>
    <input type="text" name="title" value="{{ old('title', $budget->title) }}" class="w-full border rounded px-3 py-2" required>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Jumlah (Rp)</label>
    <input type="number" name="amount" value="{{ old('amount', $budget->amount) }}" class="w-full border rounded px-3 py-2" required>
</div>
