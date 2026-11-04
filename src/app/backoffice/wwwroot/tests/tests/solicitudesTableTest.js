const $ = require('jquery');

global.$ = $;
global.jQuery = $;

function loadTableScript() {
    jest.resetModules();
    delete require.cache[require.resolve('../../js/pages/solicitudes/list/table')];
    require('../../js/pages/solicitudes/list/table');
}

function waitReady() {
    return new Promise((resolve) => {
        setTimeout(resolve, 0);
    });
}

describe('solicitudes list table', () => {
    beforeEach(() => {
        document.documentElement.className = '';
        document.body.innerHTML = '';
        $.fn.DataTable = jest.fn();
    });

    afterEach(() => {
        delete $.fn.DataTable;
    });

    test('marca el documento como habilitado para javascript', async () => {
        loadTableScript();
        await waitReady();

        expect(document.documentElement.classList.contains('js')).toBe(true);
    });

    test('no inicializa DataTable si no existe la tabla', async () => {
        loadTableScript();
        await waitReady();

        expect($.fn.DataTable).not.toHaveBeenCalled();
    });

    test('no inicializa DataTable si el plugin no esta disponible', async () => {
        document.body.innerHTML = '<table id="solicitudes-table"></table>';
        delete $.fn.DataTable;

        expect(() => {
            loadTableScript();
        }).not.toThrow();
        await waitReady();
    });

    test('inicializa DataTable con la configuracion esperada', async () => {
        document.body.innerHTML = '<table id="solicitudes-table" data-search-label="Filtrar:"></table>';

        loadTableScript();
        await waitReady();

        expect($.fn.DataTable).toHaveBeenCalledWith({
            paging: false,
            searching: false,
            info: false,
            ordering: true,
            order: [],
            columnDefs: [
                { targets: [7], orderable: false }
            ],
            language: {
                search: 'Filtrar:'
            }
        });
    });

    test('usa la etiqueta de busqueda por defecto si no viene en data attribute', async () => {
        document.body.innerHTML = '<table id="solicitudes-table"></table>';

        loadTableScript();
        await waitReady();

        expect($.fn.DataTable.mock.calls[0][0].language.search).toBe('Buscar:');
    });
});
