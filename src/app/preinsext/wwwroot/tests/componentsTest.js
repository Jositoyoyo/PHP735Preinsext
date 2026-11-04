const $ = require('jquery');
const btnCancelar = require('../js/components/btnCancelar');
const btnExit = require('../js/components/btnExit');

global.$ = $;

describe('componentes de botones', () => {
    beforeEach(() => {
        window.translations = { confirmarSalida: 'Confirmar salida' };
        window.confirm = jest.fn();
    });

    test('btnCancelar no navega si el usuario cancela', () => {
        document.body.innerHTML = '<a class="btn-cancelar" data-href="/salir" href="/fallback">Cancelar</a>';
        window.confirm.mockReturnValue(false);

        new btnCancelar();
        const event = new MouseEvent('click', { bubbles: true, cancelable: true });
        document.querySelector('.btn-cancelar').dispatchEvent(event);

        expect(event.defaultPrevented).toBe(true);
        expect(window.confirm).toHaveBeenCalledWith('Confirmar salida');
    });

    test('btnExit no navega si el usuario cancela', () => {
        document.body.innerHTML = '<a class="btn-exit" data-href="/salir" href="/fallback">Salir</a>';
        window.confirm.mockReturnValue(false);

        new btnExit();
        const event = new MouseEvent('click', { bubbles: true, cancelable: true });
        document.querySelector('.btn-exit').dispatchEvent(event);

        expect(event.defaultPrevented).toBe(true);
        expect(window.confirm).toHaveBeenCalledWith('Confirmar salida');
    });
});
