(function () {
    'use strict';

    function init(root, fetchImpl, reload) {
        root = root && typeof root.querySelector === 'function' ? root : document;
        fetchImpl = fetchImpl || window.fetch.bind(window);
        reload = reload || function () { window.location.reload(); };
        var input = root.querySelector('[data-curso-codnum-input]');
        var button = root.querySelector('[data-curso-codnum-submit]');
        var error = root.querySelector('[data-curso-codnum-error]');
        if (!input || !button || !error) { return; }

        function showError(message) {
            error.textContent = message;
            error.hidden = false;
            input.setAttribute('aria-invalid', 'true');
        }

        button.addEventListener('click', function () {
            var code = input.value.trim();
            error.hidden = true;
            input.removeAttribute('aria-invalid');
            button.disabled = true;
            fetchImpl(button.dataset.cursoCodnumUrl, {
                method: 'POST',
                headers: {'Accept': 'application/json', 'Content-Type': 'application/json'},
                body: JSON.stringify({cursoCodnum: code})
            }).then(function (response) {
                return response.json().then(function (payload) {
                    if (!response.ok || !payload.success) { throw new Error(payload.message || ''); }
                });
            }).then(function () {
                reload();
            }).catch(function (exception) {
                showError(exception.message || button.dataset.errorMessage || 'No se pudo asignar el curso.');
            }).finally(function () {
                button.disabled = false;
            });
        });
    }

    if (typeof module !== 'undefined' && module.exports) {
        module.exports = {init: init};
        return;
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { init(document); });
    } else {
        init();
    }
})();
