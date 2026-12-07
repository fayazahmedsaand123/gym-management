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

    const notificationTrigger = document.querySelector('[data-notification-trigger]');
    const notificationDot = document.querySelector('[data-notification-dot]');

    if (notificationTrigger && notificationDot) {
        const count = Number(notificationTrigger.dataset.notificationCount || 0);
        const storageKey = 'gym-notifications-dismissed-count';
        const dismissedCount = Number(window.localStorage.getItem(storageKey) || 0);

        if (count > 0 && dismissedCount >= count) {
            notificationDot.classList.add('d-none');
        }

        notificationTrigger.addEventListener('click', () => {
            if (count <= 0) {
                return;
            }

            notificationDot.classList.add('d-none');
            window.localStorage.setItem(storageKey, String(count));
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const input = document.getElementById(toggle.dataset.passwordToggle);

            if (!input) {
                return;
            }

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');

            const icon = toggle.querySelector('i');
            icon?.classList.toggle('bi-eye', !show);
            icon?.classList.toggle('bi-eye-slash', show);
        });
    });
});
