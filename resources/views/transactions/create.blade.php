<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo movimiento</title>
</head>
<body>
    <h1>Nuevo movimiento</h1>

    <form method="POST" action="{{ route('transactions.store') }}">
        @csrf

        <div>
            <label for="type">Tipo</label>
            <select name="type" id="type">
                <option value="expense" @selected(old('type') === 'expense')>Gasto</option>
                <option value="income" @selected(old('type') === 'income')>Ingreso</option>
            </select>
            @error('type') <p style="color: red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description">Descripción</label>
            <input type="text" name="description" id="description" value="{{ old('description') }}">
            @error('description') <p style="color: red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="amount">Monto</label>
            <input type="number" step="0.01" name="amount" id="amount" value="{{ old('amount') }}">
            @error('amount') <p style="color: red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="category_id">Categoría</label>
            <select name="category_id" id="category_id">
                <option value="">Elegí una...</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p style="color: red">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date">Fecha</label>
            <input type="date" name="date" id="date" value="{{ old('date', now()->format('Y-m-d')) }}">
            @error('date') <p style="color: red">{{ $message }}</p> @enderror
        </div>

        <button type="submit">Guardar</button>
        <a href="{{ route('transactions.index') }}">Cancelar</a>
    </form>
</body>
</html>