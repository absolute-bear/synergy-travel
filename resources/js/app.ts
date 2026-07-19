import '../scss/app.scss';
import * as bootstrap from 'bootstrap';

declare global {
    interface Window {
        bootstrap: typeof bootstrap;
    }
}
window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll<HTMLElement>('.alert-auto-dismiss').forEach((el) => {
        window.setTimeout(() => {
            bootstrap.Alert.getOrCreateInstance(el).close();
        }, 5000);
    });
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) {
        return;
    }
    const message = form.dataset.confirm;
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});
