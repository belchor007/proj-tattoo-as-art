import { formatBookingPreview } from './booking.js';

document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('#main-nav');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', () => {
            const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!isOpen));
            menuButton.querySelector('.sr-only').textContent = isOpen ? 'Abrir menu' : 'Fechar menu';
            navigation.classList.toggle('is-open', !isOpen);
        });

        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.querySelector('.sr-only').textContent = 'Abrir menu';
                navigation.classList.remove('is-open');
            });
        });
    }

    const form = document.querySelector('#booking-form');
    const fieldset = form?.querySelector('fieldset');
    const status = document.querySelector('#form-status');
    const preview = document.querySelector('#booking-preview');
    const previewText = document.querySelector('#booking-preview-text');

    if (!form || !fieldset || !status || !preview || !previewText) return;

    const initialStatus = 'Use apenas dados fictícios. O resumo é gerado no navegador, sem envio ou armazenamento pelo site.';
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!form.reportValidity()) return;

        const result = formatBookingPreview(new FormData(form));
        if (result.invalidField) {
            const input = form.elements.namedItem(result.invalidField);
            if (input) {
                input.setCustomValidity('Preencha este campo com dados fictícios.');
                input.reportValidity();
            }
            return;
        }

        previewText.textContent = result.text;
        preview.hidden = false;
        status.textContent = 'Simulação concluída. Nenhuma mensagem foi enviada e nenhum agendamento foi realizado.';
    });

    form.addEventListener('input', (event) => {
        if (typeof event.target.setCustomValidity === 'function') {
            event.target.setCustomValidity('');
        }
        preview.hidden = true;
        previewText.textContent = '';
        status.textContent = initialStatus;
    });

    // Keep all controls disabled when JavaScript cannot initialize the local demo.
    status.textContent = initialStatus;
    fieldset.disabled = false;
});
