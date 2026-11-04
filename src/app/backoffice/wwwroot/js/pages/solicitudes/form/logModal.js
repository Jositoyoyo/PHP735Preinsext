(function () {
    'use strict';

    function byId(id) {
        return document.getElementById(id);
    }

    function setVisible(element, visible) {
        if (!element) {
            return;
        }

        element.classList.toggle('d-none', !visible);
    }

    function setErrorText(errorElement, message) {
        if (!errorElement) {
            return;
        }

        errorElement.textContent = message || errorElement.dataset.defaultMessage || errorElement.textContent;
    }

    function appendCell(row, value) {
        var cell = document.createElement('td');
        cell.textContent = value || '-';
        row.appendChild(cell);
    }

    function renderRows(tableBody, items) {
        tableBody.textContent = '';

        items.forEach(function (item) {
            var row = document.createElement('tr');
            appendCell(row, item.falta);
            appendCell(row, item.estadoAnterior);
            appendCell(row, item.estadoNuevo);
            appendCell(row, item.observaciones);
            appendCell(row, item.usuario);
            tableBody.appendChild(row);
        });
    }

    function initSolicitudLogModal() {
        var button = byId('btnOpenLog');
        var modalElement = byId('solicitudLogModal');
        var loading = byId('solicitudLogLoading');
        var empty = byId('solicitudLogEmpty');
        var error = byId('solicitudLogError');
        var tableWrapper = byId('solicitudLogTableWrapper');
        var tableBody = byId('solicitudLogTableBody');

        if (!button || !modalElement || !tableBody || typeof bootstrap === 'undefined') {
            return;
        }

        if (error && !error.dataset.defaultMessage) {
            error.dataset.defaultMessage = error.textContent;
        }

        var modal = new bootstrap.Modal(modalElement);

        button.addEventListener('click', function () {
            var url = button.getAttribute('data-log-url');
            modal.show();

            setVisible(loading, true);
            setVisible(empty, false);
            setVisible(error, false);
            setVisible(tableWrapper, false);
            tableBody.textContent = '';

            if (!url) {
                setVisible(loading, false);
                setVisible(error, true);
                return;
            }

            fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            })
                .then(function (response) {
                    return response.json().then(function (payload) {
                        if (!response.ok || !payload.success) {
                            throw new Error(payload.message || '');
                        }

                        return payload;
                    });
                })
                .then(function (payload) {
                    var items = Array.isArray(payload.items) ? payload.items : [];
                    setVisible(loading, false);

                    if (!items.length) {
                        setVisible(empty, true);
                        return;
                    }

                    renderRows(tableBody, items);
                    setVisible(tableWrapper, true);
                })
                .catch(function (exception) {
                    setVisible(loading, false);
                    setErrorText(error, exception.message);
                    setVisible(error, true);
                });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSolicitudLogModal);
    } else {
        initSolicitudLogModal();
    }
})();
