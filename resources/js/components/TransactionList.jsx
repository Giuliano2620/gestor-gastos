import { useState } from 'react';
import SummaryCards from './SummaryCards';

const money = new Intl.NumberFormat('es-AR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

const fieldClasses =
    'rounded-lg border border-slate-300 bg-white px-3 py-2 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200';

export default function TransactionList({ transactions, csrf }) {
    const [search, setSearch] = useState('');
    const [type, setType] = useState('all');
    const [category, setCategory] = useState('all');

    const categories = [...new Set(transactions.map((t) => t.category))].sort((a, b) =>
        a.localeCompare(b, 'es')
    );

    const visible = transactions.filter((t) => {
        const matchesType = type === 'all' || t.type === type;
        const matchesCategory = category === 'all' || t.category === category;
        const matchesSearch = t.description
            .toLowerCase()
            .includes(search.toLowerCase());

        return matchesType && matchesCategory && matchesSearch;
    });

    const hasFilters = search !== '' || type !== 'all' || category !== 'all';

    function clearFilters() {
        setSearch('');
        setType('all');
        setCategory('all');
    }

    return (
        <div>
            <SummaryCards transactions={visible} />

            <div className="mb-4 flex flex-col gap-3 sm:flex-row">
                <input
                    type="text"
                    value={search}
                    onChange={(e) => setSearch(e.target.value)}
                    placeholder="Buscar por descripción..."
                    className={`w-full ${fieldClasses}`}
                />

                <select
                    value={type}
                    onChange={(e) => setType(e.target.value)}
                    className={fieldClasses}
                >
                    <option value="all">Todos los tipos</option>
                    <option value="income">Ingresos</option>
                    <option value="expense">Gastos</option>
                </select>

                <select
                    value={category}
                    onChange={(e) => setCategory(e.target.value)}
                    className={fieldClasses}
                >
                    <option value="all">Todas las categorías</option>
                    {categories.map((name) => (
                        <option key={name} value={name}>
                            {name}
                        </option>
                    ))}
                </select>

                {hasFilters && (
                    <button
                        type="button"
                        onClick={clearFilters}
                        className="rounded-lg px-3 py-2 text-sm text-slate-500 hover:underline"
                    >
                        Limpiar
                    </button>
                )}
            </div>

            <div className="overflow-x-auto rounded-xl bg-white shadow-sm">
                <table className="w-full text-left text-sm">
                    <thead className="border-b border-slate-200 bg-slate-50 text-slate-500">
                        <tr>
                            <th className="px-4 py-3 font-medium">Fecha</th>
                            <th className="px-4 py-3 font-medium">Descripción</th>
                            <th className="px-4 py-3 font-medium">Categoría</th>
                            <th className="px-4 py-3 text-right font-medium">Monto</th>
                            <th className="px-4 py-3 text-right font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100">
                        {visible.map((t) => (
                            <tr key={t.id} className="hover:bg-slate-50">
                                <td className="px-4 py-3">{t.date}</td>
                                <td className="px-4 py-3">{t.description}</td>
                                <td className="px-4 py-3">
                                    <span className="rounded-full bg-slate-100 px-2 py-1 text-xs">
                                        {t.category}
                                    </span>
                                </td>
                                <td
                                    className={`px-4 py-3 text-right font-semibold ${
                                        t.type === 'income' ? 'text-emerald-600' : 'text-rose-600'
                                    }`}
                                >
                                    {t.type === 'income' ? '+' : '-'}${money.format(t.amount)}
                                </td>
                                <td className="px-4 py-3 text-right">
                                    <a href={t.editUrl} className="text-sky-600 hover:underline">
                                        Editar
                                    </a>

                                    <form
                                        method="POST"
                                        action={t.deleteUrl}
                                        className="ml-3 inline"
                                        onSubmit={(e) => {
                                            if (!confirm('¿Borrar este movimiento?')) {
                                                e.preventDefault();
                                            }
                                        }}
                                    >
                                        <input type="hidden" name="_token" value={csrf} />
                                        <input type="hidden" name="_method" value="DELETE" />
                                        <button type="submit" className="text-rose-600 hover:underline">
                                            Borrar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        ))}

                        {visible.length === 0 && (
                            <tr>
                                <td colSpan={5} className="px-4 py-8 text-center text-slate-500">
                                    No hay movimientos que coincidan.
                                </td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
        </div>
    );
}