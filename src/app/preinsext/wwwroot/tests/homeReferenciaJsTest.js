const $ = require('jquery');
const homeJs = require('../js/pages/home/homeJs');
const referenciaJs = require('../js/pages/referencia/referenciaJs');

global.$ = $;

describe('homeJs', () => {
    beforeEach(() => {
        window.translations = { borrarSesionAnterior: 'Borrar sesion anterior' };
        window.confirm = jest.fn();
        document.body.innerHTML = '<a id="btn-nueva-preinscripcion" href="/nueva">Nueva</a>';
    });

    test('cancela la navegacion si no se confirma borrar sesion anterior', () => {
        window.confirm.mockReturnValue(false);
        const page = new homeJs();
        page.events();

        const event = $.Event('click');
        $('#btn-nueva-preinscripcion').trigger(event);

        expect(event.isDefaultPrevented()).toBe(true);
        expect(window.confirm).toHaveBeenCalledWith('Borrar sesion anterior');
    });
});

describe('referenciaJs', () => {
    beforeEach(() => {
        window.translations = {
            confirmReferencia: 'Recordar referencia',
            nuevaSolicitud: 'Nueva solicitud'
        };
        window.routes = {
            recordarReferenciaUrl: '/recordar',
            nuevaSolicitudUrl: '/nueva'
        };
        window.confirm = jest.fn();
        window.alert = jest.fn();
        global.postAjax = jest.fn();
        global.handleAjaxError = jest.fn();
        document.body.innerHTML = `
            <button class="btn" id="btn_recordar"></button>
            <button class="btn" id="btn-nueva-preinscripcion"></button>
            <div id="alertas"></div>
        `;
    });

    test('no recuerda referencia si no se confirma', () => {
        window.confirm.mockReturnValue(false);

        new referenciaJs();
        $('#btn_recordar').trigger('click');

        expect(global.postAjax).not.toHaveBeenCalled();
    });

    test('recuerda referencia con llamada ajax y reactiva botones', async () => {
        window.confirm.mockReturnValue(true);
        global.postAjax.mockResolvedValue('ok');

        new referenciaJs();
        $('#btn_recordar').trigger('click');
        await Promise.resolve();

        expect(global.postAjax).toHaveBeenCalledWith('/recordar', {}, { dataType: 'json' });
        expect(window.alert).toHaveBeenCalledWith('ok');
        expect($('.btn').prop('disabled')).toBe(false);
    });
});
