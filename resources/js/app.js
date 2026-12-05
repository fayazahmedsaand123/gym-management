import './bootstrap';
import 'bootstrap';
import { Chart, registerables } from 'chart.js';
import JsBarcode from 'jsbarcode';

Chart.register(...registerables);

window.Chart = Chart;
window.JsBarcode = JsBarcode;

document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.app-sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');

    document.querySelectorAll('[data-sidebar-toggle]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            sidebar?.classList.toggle('show');
            backdrop?.classList.toggle('show');
        });
    });

    backdrop?.addEventListener('click', () => {
        sidebar?.classList.remove('show');
        backdrop.classList.remove('show');
    });
});
