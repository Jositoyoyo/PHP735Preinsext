const $ = require('jquery');
const accesoJs = require('../js/pages/acceso/accesoJs');

global.$ = $;

describe('accesoJs', () => {
    beforeEach(() => {
        document.body.innerHTML = `
            <form id="login-form">
                <select id="tipoDocumento" name="login[tipoDocumento]">
                    <option value="">Seleccione</option>
                    <option value="dni">DNI</option>
                    <option value="nie">NIE</option>
                </select>

                <input id="numDocumento" name="login[numDocumento]" type="text" />

                <input id="aceptoPolitica" name="login[aceptoPolitica]" type="checkbox" />

                <button id="login_button" type="button">Entrar</button>
            </form>
        `;
    });

    test('deshabilita el botón inicialmente si los campos están vacíos', () => {
        new accesoJs();

        expect($('#login_button').prop('disabled')).toBe(true);
    });

    test('habilita el botón cuando todos los campos son válidos', () => {
        new accesoJs();

        $('#tipoDocumento').val('dni').trigger('change');
        $('#numDocumento').val('12345678A').trigger('input');
        $('#aceptoPolitica').prop('checked', true).trigger('change');

        expect($('#login_button').prop('disabled')).toBe(false);
    });

    test('deshabilita el botón si falta el número de documento', () => {
        new accesoJs();

        $('#tipoDocumento').val('dni').trigger('change');
        $('#numDocumento').val('').trigger('input');
        $('#aceptoPolitica').prop('checked', true).trigger('change');

        expect($('#login_button').prop('disabled')).toBe(true);
    });

    test('deshabilita el botón si no se acepta la política', () => {
        new accesoJs();

        $('#tipoDocumento').val('dni').trigger('change');
        $('#numDocumento').val('12345678A').trigger('input');
        $('#aceptoPolitica').prop('checked', false).trigger('change');

        expect($('#login_button').prop('disabled')).toBe(true);
    });

    test('hace submit cuando el botón está habilitado', () => {
        const submitHandler = jest.fn();

        $('#login-form').on('submit', function (event) {
            event.preventDefault();
            submitHandler();
        });

        new accesoJs();

        $('#tipoDocumento').val('dni').trigger('change');
        $('#numDocumento').val('12345678A').trigger('input');
        $('#aceptoPolitica').prop('checked', true).trigger('change');

        $('#login_button').trigger('click');

        expect(submitHandler).toHaveBeenCalledTimes(1);
    });

    test('no hace submit cuando el botón está deshabilitado', () => {
        const submitHandler = jest.fn();

        $('#login-form').on('submit', function (event) {
            event.preventDefault();
            submitHandler();
        });

        new accesoJs();

        $('#login_button').trigger('click');

        expect(submitHandler).not.toHaveBeenCalled();
    });

    test('no rompe si no existe el formulario', () => {
        document.body.innerHTML = '';

        expect(() => {
            new accesoJs();
        }).not.toThrow();
    });
});
