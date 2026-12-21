const $ = require('jquery');
global.$ = $;
global.jQuery = $;

test('configura búsqueda, paginación y ordenación sin ordenar acciones', async () => {
    document.body.innerHTML = '<table id="cursos-table" data-search-label="Buscar:"></table>';
    $.fn.DataTable = jest.fn();
    jest.resetModules();
    require('../../js/pages/cursos/list/table');
    document.dispatchEvent(new Event('DOMContentLoaded'));
    await new Promise(resolve => setTimeout(resolve, 50));
    expect($.fn.DataTable).toHaveBeenCalledWith({
        paging: true, searching: true, info: false, ordering: true, order: [],
        columnDefs: [{ targets: 'actions-column', orderable: false }],
        language: { search: 'Buscar:' }
    });
    delete $.fn.DataTable;
});
