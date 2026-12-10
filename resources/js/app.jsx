import './bootstrap';
import { createRoot } from 'react-dom/client';
import TransactionList from './components/TransactionList';

const el = document.getElementById('transactions-app');

if (el) {
    const transactions = JSON.parse(el.dataset.transactions);
    const csrf = el.dataset.csrf;

    createRoot(el).render(
        <TransactionList transactions={transactions} csrf={csrf} />
    );
}