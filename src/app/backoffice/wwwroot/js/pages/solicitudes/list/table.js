(function () {

    'use strict';

    document.documentElement.classList.add('js');

    $(function () {

        var $table = $('#solicitudes-table');

        if (!$table.length || !$.fn.DataTable) {
            return;
        }

        $table.DataTable({
            paging: true,
            searching: true,
            info: false,
            ordering: true,
            order: [],
            columnDefs: [
                { targets: [6], orderable: false }
            ],
            language: {
                search: $table.data('search-label') || 'Filtrar:'
            }
        });
    });
})();
