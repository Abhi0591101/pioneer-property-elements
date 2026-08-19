(function () {
    'use strict';

    function closeModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('ppe-modal-open');
    }

    function openModal(modal, trigger) {
        if (!modal || !trigger) return;
        var idField = modal.querySelector('[data-ppe-project-id]');
        var nameField = modal.querySelector('[data-ppe-project-name]');
        if (idField) idField.value = trigger.getAttribute('data-project-id') || '';
        if (nameField) nameField.textContent = trigger.getAttribute('data-project-title') || '';
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('ppe-modal-open');
        var firstInput = modal.querySelector('input[name="name"]');
        if (firstInput) window.setTimeout(function () { firstInput.focus(); }, 30);
    }

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-ppe-request-visit]');
        if (trigger) {
            event.preventDefault();
            openModal(document.getElementById('ppe-visit-modal'), trigger);
            return;
        }
        var closer = event.target.closest('[data-ppe-modal-close]');
        if (closer) {
            closeModal(closer.closest('.ppe-visit-modal'));
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal(document.querySelector('.ppe-visit-modal.is-open'));
        }
    });
})();
