(function () {
    'use strict';

    function initImportSelection() {
        var selectAll = document.getElementById('select-all-tasas');
        var importButton = document.getElementById('import-selected-tasas');
        var concept = document.getElementById('concepto-presupuesto');
        var scope = document.getElementById('ambito-presupuesto');
        var selections = Array.prototype.slice.call(
            document.querySelectorAll('.tasa-selection:not(:disabled)')
        );

        if (!selectAll || !importButton || !concept || !scope) {
            return;
        }

        function refresh() {
            var selected = selections.filter(function (checkbox) {
                return checkbox.checked;
            }).length;

            importButton.disabled = selected === 0
                || concept.value === ''
                || scope.value === '';
            selectAll.checked = selections.length > 0 && selected === selections.length;
            selectAll.indeterminate = selected > 0 && selected < selections.length;
        }

        selectAll.addEventListener('change', function () {
            selections.forEach(function (checkbox) {
                checkbox.checked = selectAll.checked;
            });
            refresh();
        });
        selections.forEach(function (checkbox) {
            checkbox.addEventListener('change', refresh);
        });
        concept.addEventListener('change', refresh);
        scope.addEventListener('change', refresh);
        refresh();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initImportSelection);
    } else {
        initImportSelection();
    }
})();
