<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis movimientos</title>
</head>
<body>
    <h1>Mis movimientos</h1>

    @if (session('success'))
    <p style="color: green">{{ session('success') }}</p>
    @endif

<p><a href="{{ route('transactions.create') }}">+ Nuevo movimiento</a></p>

    <p>Ingresos: ${{ number_format($income, 2, ',', '.') }}</p>
    <p>Gastos: ${{ number_format($expenses, 2, ',', '.') }}</p>
    <p>Balance: ${{ number_format($balance, 2, ',', '.') }}</p>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Tipo</th>
                <th>Monto</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td>{{ $t->date->format('d/m/Y') }}</td>
                    <td>{{ $t->description }}</td>
                    <td>{{ $t->category->name }}</td>
                    <td>{{ $t->type === 'income' ? 'Ingreso' : 'Gasto' }}</td>
                    <td>${{ number_format($t->amount, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Todavía no hay movimientos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>