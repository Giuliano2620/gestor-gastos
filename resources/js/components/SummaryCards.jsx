const money = new Intl.NumberFormat('es-AR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
});

function Card({ label, amount, color }) {
    return (
        <div className="rounded-xl bg-white p-5 shadow-sm">
            <p className="text-sm text-slate-500">{label}</p>
            <p className={`text-2xl font-bold ${color}`}>${money.format(amount)}</p>
        </div>
    );
}

export default function SummaryCards({ transactions }) {
    const income = transactions
        .filter((t) => t.type === 'income')
        .reduce((sum, t) => sum + t.amount, 0);

    const expenses = transactions
        .filter((t) => t.type === 'expense')
        .reduce((sum, t) => sum + t.amount, 0);

    const balance = income - expenses;

    return (
        <div className="mb-8 grid gap-4 sm:grid-cols-3">
            <Card label="Ingresos" amount={income} color="text-emerald-600" />
            <Card label="Gastos" amount={expenses} color="text-rose-600" />
            <Card
                label="Balance"
                amount={balance}
                color={balance >= 0 ? 'text-emerald-600' : 'text-rose-600'}
            />
        </div>
    );
}