<div>
    <label for="type" class="block text-sm font-medium text-slate-700">Tipo</label>
    <select name="type" id="type"
            class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
        <option value="expense" @selected(old('type', $transaction->type) === 'expense')>Gasto</option>
        <option value="income" @selected(old('type', $transaction->type) === 'income')>Ingreso</option>
    </select>
    @error('type') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium text-slate-700">Descripción</label>
    <input type="text" name="description" id="description"
           value="{{ old('description', $transaction->description) }}"
           class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
    @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="amount" class="block text-sm font-medium text-slate-700">Monto</label>
    <input type="number" step="0.01" name="amount" id="amount"
           value="{{ old('amount', $transaction->amount) }}"
           class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
    @error('amount') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="category_id" class="block text-sm font-medium text-slate-700">Categoría</label>
    <select name="category_id" id="category_id"
            class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
        <option value="">Elegí una...</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $transaction->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="date" class="block text-sm font-medium text-slate-700">Fecha</label>
    <input type="date" name="date" id="date"
          value="{{ old('date', $transaction->date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
          class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
    @error('date') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
</div>