/* VOLUNTHUB - CONFIRMACIONES GLOBALES */

(function () {
    if (window.__vhConfirmInstalled) return;
    window.__vhConfirmInstalled = true;

    function init() {
        const overlay = document.createElement('div');
        overlay.className = 'vhc-overlay';
        overlay.setAttribute('aria-hidden', 'true');

        overlay.innerHTML = `
            <div class="vhc-dialog"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="vhcTitle"
                 aria-describedby="vhcDescription">

                <div class="vhc-icon" aria-hidden="true">!</div>

                <h2 class="vhc-title" id="vhcTitle">
                    Confirmar acción
                </h2>

                <p class="vhc-description" id="vhcDescription"></p>

                <div class="vhc-actions">
                    <button type="button"
                            class="vhc-button vhc-cancel">
                        Cancelar
                    </button>

                    <button type="button"
                            class="vhc-button vhc-accept">
                        Confirmar
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(overlay);

        const dialog = overlay.querySelector('.vhc-dialog');
        const title = overlay.querySelector('.vhc-title');
        const description = overlay.querySelector('.vhc-description');
        const accept = overlay.querySelector('.vhc-accept');
        const cancel = overlay.querySelector('.vhc-cancel');

        let pending = null;
        let previousFocus = null;

        function isDelete(form) {
            return Array.from(
                form.querySelectorAll('input[name="_method"]')
            ).some(input => input.value.toUpperCase() === 'DELETE');
        }

        function close() {
            overlay.classList.remove('vhc-open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            pending = null;

            if (previousFocus && previousFocus.isConnected) {
                previousFocus.focus();
            }
        }

        function open(form, message, destructive) {
            pending = form;
            previousFocus = document.activeElement;

            dialog.dataset.type =
                destructive ? 'danger' : 'normal';

            title.textContent = destructive
                ? '¿Confirmar eliminación?'
                : '¿Confirmar acción?';

            description.textContent = message ||
                (destructive
                    ? 'Esta acción no se puede deshacer.'
                    : '¿Deseas continuar con esta operación?');

            accept.textContent = destructive
                ? 'Sí, eliminar'
                : 'Sí, continuar';

            overlay.classList.add('vhc-open');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            cancel.focus();
        }

        // CONFIRMAR FORMULARIOS, INCLUIDOS DELETE
        document.addEventListener('submit', function (event) {
            const form = event.target;

            if (!(form instanceof HTMLFormElement)) return;

            const destructive = isDelete(form);

            const submitter = event.submitter;

            const explicitMessage =
                submitter?.dataset.vhConfirm ||
                form.dataset.vhConfirm ||
                form.dataset.confirmMessage;

            if (!destructive &&
                !explicitMessage &&
                !form.classList.contains('js-confirm-delete')) {
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();

            open(
                form,
                explicitMessage,
                destructive
            );
        }, true);

        // BOTONES CON CONFIRMACION PROPIA
        document.addEventListener('click', function (event) {
            const button = event.target.closest(
                'button[data-vh-confirm], input[data-vh-confirm]'
            );

            if (!button) return;

            const form = button.form;

            if (!form) return;

            event.preventDefault();
            event.stopImmediatePropagation();

            if (!form.reportValidity()) return;

            open(
                form,
                button.dataset.vhConfirm,
                isDelete(form)
            );
        }, true);

        // SOLO SE ENVIA AL CONFIRMAR
        accept.addEventListener('click', function () {
            const form = pending;

            if (!form) return;

            if (!form.reportValidity()) return;

            close();

            // Envio nativo: evita abrir nuevamente
            // el modal y conserva CSRF y _method.
            HTMLFormElement.prototype.submit.call(form);
        });

        cancel.addEventListener('click', close);

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) close();
        });

        document.addEventListener('keydown', function (event) {
            if (!overlay.classList.contains('vhc-open')) return;

            if (event.key === 'Escape') {
                event.preventDefault();
                close();
            }

            if (event.key === 'Tab') {
                const current = document.activeElement;

                if (event.shiftKey && current === cancel) {
                    event.preventDefault();
                    accept.focus();
                } else if (!event.shiftKey && current === accept) {
                    event.preventDefault();
                    cancel.focus();
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();