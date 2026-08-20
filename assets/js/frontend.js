(function () {
    'use strict';

    function closeModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('ppe-modal-open');
    }

    function fillProjectFields(modal, trigger) {
        if (!modal || !trigger) return;

        var projectId = trigger.getAttribute('data-project-id') || '';
        var projectTitle = trigger.getAttribute('data-project-title') || '';

        // Builder/forms can opt in simply by using one of these common names.
        var idSelectors = [
            'input[name="project_id"]',
            'input[name="ppe_project_id"]',
            'input[data-ppe-project-id]'
        ];
        var titleSelectors = [
            'input[name="project"]',
            'input[name="project_name"]',
            'input[name="ppe_project"]',
            'input[data-ppe-project-title]',
            'textarea[name="project"]',
            'textarea[name="project_name"]'
        ];

        idSelectors.forEach(function (selector) {
            modal.querySelectorAll(selector).forEach(function (field) {
                field.value = projectId;
            });
        });

        titleSelectors.forEach(function (selector) {
            modal.querySelectorAll(selector).forEach(function (field) {
                field.value = projectTitle;
            });
        });

        modal.querySelectorAll('[data-ppe-project-name]').forEach(function (node) {
            node.textContent = projectTitle;
        });
    }

    function openModal(modal, trigger) {
        if (!modal || !trigger) return;
        fillProjectFields(modal, trigger);
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('ppe-modal-open');

        var firstFocusable = modal.querySelector('input:not([type="hidden"]), textarea, select, button, a[href]');
        if (firstFocusable) {
            window.setTimeout(function () { firstFocusable.focus(); }, 30);
        }

        // Allow form/popup integrations to react to the project context.
        document.dispatchEvent(new CustomEvent('ppe:request-visit-opened', {
            detail: {
                popupId: trigger.getAttribute('data-ppe-popup-id') || '',
                projectId: trigger.getAttribute('data-project-id') || '',
                projectTitle: trigger.getAttribute('data-project-title') || ''
            }
        }));
    }

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-ppe-request-visit]');
        if (trigger) {
            event.preventDefault();
            var popupId = trigger.getAttribute('data-ppe-popup-id') || '';
            if (!popupId) return;
            openModal(document.getElementById('ppe-visit-modal-' + popupId), trigger);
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
