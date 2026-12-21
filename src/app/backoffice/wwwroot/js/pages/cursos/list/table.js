(function () {
    'use strict';

    document.documentElement.classList.add('js');
    $(function () {
        var $table = $('#cursos-table');
        if (!$table.length || !$.fn.DataTable) return;
        $table.DataTable({
            paging: true,
            searching: true,
            info: false,
            ordering: true,
            order: [],
            columnDefs: [{ targets: 'actions-column', orderable: false }],
            language: { search: $table.data('search-label') || 'Filtrar:' }
        });
    });
}());
