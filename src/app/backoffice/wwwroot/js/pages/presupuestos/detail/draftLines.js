(function () {
    'use strict';

    function renumber(container) {
        var position = 0;
        container.querySelectorAll('[data-line-row]').forEach(function (row) {
            if (row.hidden) {
                return;
            }
            position += 1;
            var cell = row.querySelector('[data-line-position]');
            if (cell) {
                cell.textContent = String(position);
            }
        });
    }

    function activeRows(container) {
        return Array.prototype.filter.call(
            container.querySelectorAll('[data-line-row]'),
            function (row) {
                return !row.hidden;
            }
        );
    }

    function moveRow(row, direction, container) {
        var rows = activeRows(container);
        var index = rows.indexOf(row);
        var targetIndex = index + direction;

        if (index < 0 || targetIndex < 0 || targetIndex >= rows.length) {
            return false;
        }

        var target = rows[targetIndex];
        var reference = direction < 0 ? target : target.nextSibling;
        if (reference !== row) {
            container.insertBefore(row, reference);
        }
        renumber(container);
        return true;
    }

    function moneyToCents(value) {
        var match = /^(\d+)(?:[.,](\d{1,2}))?$/.exec(String(value || '').trim());
        if (!match) {
            return 0;
        }

        var decimals = ((match[2] || '') + '00').slice(0, 2);
        return (parseInt(match[1], 10) * 100) + parseInt(decimals, 10);
    }

    function quantityToInteger(value) {
        var normalized = String(value || '').trim();
        return /^[1-9]\d*$/.test(normalized) ? parseInt(normalized, 10) : 0;
    }

    function formatCents(cents) {
        var decimals = String(cents % 100);
        return Math.floor(cents / 100) + '.' + ('0' + decimals).slice(-2);
    }

    function refreshTotals(root) {
        var subtotal = 0;
        root.querySelectorAll('[data-line-row]').forEach(function (row) {
            if (row.hidden) {
                return;
            }

            var price = row.querySelector('[data-line-price]');
            var quantity = row.querySelector('[data-line-quantity]');
            if (price && quantity) {
                subtotal += moneyToCents(price.value) * quantityToInteger(quantity.value);
            }
        });

        var formattedTotal = formatCents(subtotal);
        var subtotalElement = document.querySelector('[data-budget-subtotal]');
        var totalElement = document.querySelector('[data-budget-total]');
        if (subtotalElement) {
            subtotalElement.textContent = formattedTotal;
        }
        if (totalElement) {
            totalElement.textContent = formattedTotal;
        }
    }

    function initDraftLines() {
        var root = document.getElementById('presupuesto-draft-lines');
        var template = document.getElementById('presupuesto-new-line-template');
        var addButton = document.getElementById('presupuesto-add-line');
        if (!root || !template || !addButton) {
            return;
        }

        var container = root.querySelector('[data-lines-container]');
        if (!container) {
            return;
        }
        var nextIndex = parseInt(root.dataset.nextIndex || '0', 10);
        var dragState = null;

        function clearDropTarget() {
            container.querySelectorAll('[data-line-row].presupuesto-line-drop-target')
                .forEach(function (row) {
                    row.classList.remove('presupuesto-line-drop-target');
                });
        }

        function finishPointerDrag() {
            if (!dragState) {
                return;
            }

            if (dragState.handle.releasePointerCapture) {
                try {
                    dragState.handle.releasePointerCapture(dragState.pointerId);
                } catch (exception) {
                    // The pointer may already have been released by the browser.
                }
            }
            dragState.row.classList.remove('presupuesto-line-dragging');
            dragState.handle.setAttribute('aria-grabbed', 'false');
            clearDropTarget();
            dragState = null;
        }

        function moveDraggedRow(event) {
            if (!dragState || dragState.pointerId !== event.pointerId) {
                return;
            }

            if (typeof document.elementFromPoint !== 'function') {
                return;
            }

            var element = document.elementFromPoint(event.clientX, event.clientY);
            var target = element && element.closest('[data-line-row]');
            if (!target || target === dragState.row || target.hidden) {
                return;
            }

            var bounds = target.getBoundingClientRect();
            var insertAfter = event.clientY >= bounds.top + (bounds.height / 2);
            var reference = insertAfter ? target.nextSibling : target;
            if (reference !== dragState.row) {
                container.insertBefore(dragState.row, reference);
                renumber(container);
            }

            clearDropTarget();
            target.classList.add('presupuesto-line-drop-target');
        }

        function refreshRateValidity() {
            var selected = {};
            container.querySelectorAll('[data-line-row]').forEach(function (row) {
                if (row.hidden) {
                    return;
                }
                var select = row.querySelector('[data-rate-select]');
                if (!select) {
                    return;
                }
                select.setCustomValidity('');
                if (!select.value) {
                    return;
                }
                if (selected[select.value]) {
                    select.setCustomValidity(root.dataset.rateDuplicate || '');
                    selected[select.value].setCustomValidity(
                        root.dataset.rateDuplicate || ''
                    );
                } else {
                    selected[select.value] = select;
                }
            });
        }

        function fillRateFields(select) {
            var row = select.closest('[data-line-row]');
            var option = select.options[select.selectedIndex];
            if (!row || !option) {
                return;
            }
            var values = {
                '[data-line-concept]': option.dataset.concept || '',
                '[data-line-price]': option.dataset.price || ''
            };
            Object.keys(values).forEach(function (selector) {
                var field = row.querySelector(selector);
                if (field) {
                    field.value = values[selector];
                }
            });
            refreshRateValidity();
            refreshTotals(root);
        }

        addButton.addEventListener('click', function () {
            var fragment = template.content.cloneNode(true);
            var row = fragment.querySelector('[data-line-row]');
            row.querySelectorAll('[data-line-field]').forEach(function (field) {
                field.name = 'lineas[' + nextIndex + '][' + field.dataset.lineField + ']';
            });
            nextIndex += 1;
            container.appendChild(fragment);
            renumber(container);
            refreshRateValidity();
            refreshTotals(root);
        });

        container.addEventListener('change', function (event) {
            if (event.target.matches('[data-rate-select]')) {
                fillRateFields(event.target);
            }
        });

        container.addEventListener('keydown', function (event) {
            var handle = event.target.closest('[data-line-drag-handle]');
            if (!handle) {
                return;
            }

            var row = handle.closest('[data-line-row]');
            var direction = event.key === 'ArrowUp' ? -1 : event.key === 'ArrowDown' ? 1 : 0;
            if (!row || !direction) {
                return;
            }

            event.preventDefault();
            if (moveRow(row, direction, container)) {
                handle.focus();
            }
        });

        container.addEventListener('pointerdown', function (event) {
            var handle = event.target.closest('[data-line-drag-handle]');
            if (!handle || (event.pointerType === 'mouse' && event.button !== 0)) {
                return;
            }

            var row = handle.closest('[data-line-row]');
            if (!row || row.hidden) {
                return;
            }

            dragState = {
                handle: handle,
                pointerId: event.pointerId,
                row: row
            };
            handle.focus();
            row.classList.add('presupuesto-line-dragging');
            handle.setAttribute('aria-grabbed', 'true');
            if (handle.setPointerCapture) {
                handle.setPointerCapture(event.pointerId);
            }
            event.preventDefault();
        });

        document.addEventListener('pointermove', function (event) {
            if (!dragState || dragState.pointerId !== event.pointerId) {
                return;
            }
            event.preventDefault();
            moveDraggedRow(event);
        });

        document.addEventListener('pointerup', function (event) {
            if (dragState && dragState.pointerId === event.pointerId) {
                finishPointerDrag();
            }
        });

        document.addEventListener('pointercancel', function (event) {
            if (dragState && dragState.pointerId === event.pointerId) {
                finishPointerDrag();
            }
        });

        container.addEventListener('input', function (event) {
            if (event.target.matches('[data-line-quantity]')) {
                refreshTotals(root);
            }
        });

        container.addEventListener('click', function (event) {
            var button = event.target.closest('[data-delete-line]');
            if (!button) {
                return;
            }
            var row = button.closest('[data-line-row]');
            if (!row) {
                return;
            }
            if (row.dataset.persisted === '1') {
                if (!window.confirm(root.dataset.deleteConfirm || '')) {
                    return;
                }
                var deleteInput = row.querySelector('[data-delete-input]');
                if (deleteInput) {
                    deleteInput.value = '1';
                }
                row.hidden = true;
            } else {
                row.remove();
            }
            renumber(container);
            refreshRateValidity();
            refreshTotals(root);
        });

        renumber(container);
        refreshRateValidity();
        refreshTotals(root);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDraftLines);
    } else {
        initDraftLines();
    }
})();
