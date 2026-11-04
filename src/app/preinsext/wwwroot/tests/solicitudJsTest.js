const $ = require('jquery');
const alojamientoJs = require('../js/pages/solicitud/alojamientoJs');
const datosPersonalesJs = require('../js/pages/solicitud/datosPersonalesJs');
const documentacionJs = require('../js/pages/solicitud/documentacionJs');
const registrarJs = require('../js/pages/solicitud/registrarJs');
const seleccionarTipoCursoJs = require('../js/pages/solicitud/seleccionarTipoCursoJs');
const seleccionarCursoCuceJs = require('../js/pages/solicitud/seleccionarCursoCuceJs');
const seleccionarCursoCefeJs = require('../js/pages/solicitud/seleccionarCursoCefeJs');

global.$ = $;

describe('alojamientoJs', () => {
    beforeEach(() => {
        document.body.innerHTML = `
            <form id="form">
                <input id="form_aloj_check" type="checkbox" />
                <input id="form_aloj_no_check" type="checkbox" />
                <div id="div_alojamiento"></div>
                <select id="form_aloj_tipo"><option value="">Seleccione</option><option value="res">Residencia</option></select>
                <input id="form_aloj_fini" />
                <input id="form_aloj_ffin" />
                <input id="form_aloj_familia" type="checkbox" />
                <span id="error_fechas"></span>
                <button id="btn_submit"></button>
            </form>
        `;
    });

    test('deshabilita y limpia campos si no se solicita alojamiento', () => {
        $('#form_aloj_tipo').val('res');
        $('#form_aloj_fini').val('2026-07-01');
        $('#form_aloj_ffin').val('2026-07-10');
        $('#form_aloj_familia').prop('checked', true);

        new alojamientoJs();
        $('#form_aloj_no_check').trigger('change');

        expect($('#form_aloj_tipo').prop('disabled')).toBe(true);
        expect($('#form_aloj_tipo').prop('required')).toBe(false);
        expect($('#form_aloj_fini').val()).toBe('');
        expect($('#form_aloj_familia').prop('checked')).toBe(false);
        expect($('#div_alojamiento').css('display')).toBe('none');
    });

    test('habilita y marca requeridos los campos si se solicita alojamiento', () => {
        new alojamientoJs();
        $('#form_aloj_check').trigger('change');

        expect($('#form_aloj_tipo').prop('disabled')).toBe(false);
        expect($('#form_aloj_tipo').prop('required')).toBe(true);
        expect($('#div_alojamiento').css('display')).not.toBe('none');
    });
});

describe('datosPersonalesJs', () => {
    beforeEach(() => {
        jest.useFakeTimers();
        jest.setSystemTime(new Date('2026-06-10T12:00:00Z'));
        document.body.innerHTML = `
            <form id="form">
                <input id="form_datnacto" />
                <div id="esMenor" style="display:none"></div>
                <button id="btnSubmit"></button>
            </form>
        `;
    });

    afterEach(() => {
        jest.useRealTimers();
    });

    test('muestra aviso y marca invalida una fecha de menor de edad', () => {
        new datosPersonalesJs();

        $('#form_datnacto').val('2010-06-11').trigger('change');

        expect($('#form_datnacto').hasClass('is-invalid')).toBe(true);
        expect($('#esMenor').css('display')).not.toBe('none');
    });

    test('deshabilita el boton al enviar formulario', () => {
        new datosPersonalesJs();

        $('#form').trigger('submit');

        expect($('#btnSubmit').attr('disabled')).toBe('disabled');
    });
});

describe('documentacionJs', () => {
    beforeEach(() => {
        window.alert = jest.fn();
        window.translations = {
            archivoFormatoNoPermitido: 'El formato del archivo no es válido. Formatos permitidos: %formatos%',
            archivoTamanoNoPermitido: 'El archivo supera el tamaño máximo permitido (%tamano%).'
        };
        document.body.innerHTML = `
            <input id="DOC_DNI" type="file" allow="pdf" size="1048576" />
            <input id="DOC_DNI_action" />
            <button class="btn-quitar-documento" codalf="DOC_DNI" style="display:none"></button>
            <button class="btn-cambiar-documento" codalf="DOC_DNI"></button>
            <button id="btn_DOC_DNI"></button>
        `;
    });

    test('muestra el boton de quitar documento cuando se selecciona archivo', () => {
        new documentacionJs();
        Object.defineProperty($('#DOC_DNI')[0], 'value', {
            value: 'C:\\fakepath\\dni.pdf',
            configurable: true
        });
        Object.defineProperty($('#DOC_DNI')[0], 'files', {
            value: [new File(['contenido'], 'dni.pdf', { type: 'application/pdf' })],
            configurable: true
        });

        $('#DOC_DNI').trigger('change');

        expect($('#DOC_DNI').hasClass('is-invalid')).toBe(false);
        expect($('.btn-quitar-documento').css('display')).not.toBe('none');
        expect(window.alert).not.toHaveBeenCalled();
    });

    test('avisa y limpia el input cuando el formato no esta permitido', () => {
        new documentacionJs();
        Object.defineProperty($('#DOC_DNI')[0], 'value', {
            value: 'C:\\fakepath\\dni.jpg',
            configurable: true
        });
        Object.defineProperty($('#DOC_DNI')[0], 'files', {
            value: [new File(['contenido'], 'dni.jpg', { type: 'image/jpeg' })],
            configurable: true
        });

        $('#DOC_DNI').trigger('change');

        expect(window.alert).toHaveBeenCalledWith('El formato del archivo no es válido. Formatos permitidos: pdf');
        expect($('#DOC_DNI').hasClass('is-invalid')).toBe(true);
        expect($('#DOC_DNI').val()).toBe('');
        expect($('.btn-quitar-documento').css('display')).toBe('none');
    });

    test('avisa y limpia el input cuando el tamano supera el maximo permitido', () => {
        new documentacionJs();
        $('#DOC_DNI').attr('size', '4');
        Object.defineProperty($('#DOC_DNI')[0], 'value', {
            value: 'C:\\fakepath\\dni.pdf',
            configurable: true
        });
        Object.defineProperty($('#DOC_DNI')[0], 'files', {
            value: [new File(['contenido'], 'dni.pdf', { type: 'application/pdf' })],
            configurable: true
        });

        $('#DOC_DNI').trigger('change');

        expect(window.alert).toHaveBeenCalledWith('El archivo supera el tamaño máximo permitido (4 bytes).');
        expect($('#DOC_DNI').hasClass('is-invalid')).toBe(true);
        expect($('#DOC_DNI').val()).toBe('');
        expect($('.btn-quitar-documento').css('display')).toBe('none');
    });

    test('marca eliminar al cambiar un documento existente', () => {
        new documentacionJs();

        $('.btn-cambiar-documento').trigger('click');

        expect($('#DOC_DNI_action').val()).toBe('eliminar');
        expect($('#btn_DOC_DNI').css('display')).toBe('none');
        expect($('.btn-cambiar-documento').css('display')).toBe('none');
    });
});

describe('registrarJs', () => {
    beforeEach(() => {
        window.translations = {
            aceptarCondiciones: 'Debe aceptar condiciones',
            enviarSolicitud: 'Enviar solicitud'
        };
        window.alert = jest.fn();
        window.confirm = jest.fn();
        document.body.innerHTML = `
            <form id="form"></form>
            <input id="form_acepto_condiciones" type="checkbox" />
            <button id="btn-registrar" type="button"></button>
        `;
    });

    test('avisa y no envia si no se aceptan condiciones', () => {
        const submitHandler = jest.fn((event) => event.preventDefault());
        $('#form').on('submit', submitHandler);

        new registrarJs();
        $('#btn-registrar').trigger('click');

        expect(window.alert).toHaveBeenCalledWith('Debe aceptar condiciones');
        expect($('#form_acepto_condiciones').hasClass('is-invalid')).toBe(true);
        expect(submitHandler).not.toHaveBeenCalled();
    });

    test('envia si acepta condiciones y confirma', () => {
        const submitHandler = jest.fn((event) => event.preventDefault());
        window.confirm.mockReturnValue(true);
        $('#form').on('submit', submitHandler);

        new registrarJs();
        $('#form_acepto_condiciones').prop('checked', true);
        $('#btn-registrar').trigger('click');

        expect(window.confirm).toHaveBeenCalledWith('Enviar solicitud');
        expect(submitHandler).toHaveBeenCalledTimes(1);
    });
});

describe('seleccion de cursos', () => {
    beforeEach(() => {
        window.translations = { cambiarTipoCurso: 'Cambiar tipo' };
        window.confirm = jest.fn();
    });

    test('seleccionarTipoCurso agrega input y envia formulario si no requiere confirmacion', () => {
        document.body.innerHTML = '<form id="form"></form><button class="btn-tipo-curso" data-value="7"></button>';
        const submitHandler = jest.fn((event) => event.preventDefault());
        $('#form').on('submit', submitHandler);

        new seleccionarTipoCursoJs();
        $('.btn-tipo-curso').trigger('click');

        expect($('input[name="tipo_codnum"]').val()).toBe('7');
        expect(submitHandler).toHaveBeenCalledTimes(1);
    });

    test('seleccionarTipoCurso no envia si el cambio no se confirma', () => {
        document.body.innerHTML = '<form id="form"></form><button class="btn-tipo-curso" data-value="7"></button>';
        const submitHandler = jest.fn((event) => event.preventDefault());
        window.confirm.mockReturnValue(false);
        $('#form').on('submit', submitHandler);

        new seleccionarTipoCursoJs({ TipoCodnum: 1 });
        $('.btn-tipo-curso').trigger('click');

        expect($('input[name="tipo_codnum"]').length).toBe(0);
        expect(submitHandler).not.toHaveBeenCalled();
    });

    test('seleccionarCursoCefe marca curso, agrega input y envia formulario', () => {
        document.body.innerHTML = '<form id="form"></form><button class="btn-curso btn-secondary" data-value="12"></button><div id="cursos-cards"></div>';
        const submitHandler = jest.fn((event) => event.preventDefault());
        $('#form').on('submit', submitHandler);

        new seleccionarCursoCefeJs();
        $('.btn-curso').trigger('click');

        expect($('.btn-curso').hasClass('btn-primary')).toBe(true);
        expect($('input[name="curso_codnum"]').val()).toBe('12');
        expect(submitHandler).toHaveBeenCalledTimes(1);
    });

    test('seleccionarCursoCuce reutiliza input, resetea otra fecha y envia formulario', () => {
        document.body.innerHTML = `
            <form id="form"><input name="curso_codnum" value="old" /></form>
            <button class="btn-curso btn-secondary" data-value="21"></button>
            <button id="btn_otra_fecha"></button>
            <input id="otra_fecha" type="checkbox" checked />
            <input id="otra_fini" value="2026-07-01" />
            <input id="otra_ffin" value="2026-07-10" />
            <div id="error_fechas"></div>
        `;
        const submitHandler = jest.fn((event) => event.preventDefault());
        $('#form').on('submit', submitHandler);

        new seleccionarCursoCuceJs();
        $('.btn-curso').trigger('click');

        expect($('input[name="curso_codnum"]').length).toBe(1);
        expect($('input[name="curso_codnum"]').val()).toBe('21');
        expect($('#otra_fecha').prop('checked')).toBe(false);
        expect($('#otra_fini').prop('disabled')).toBe(true);
        expect(submitHandler).toHaveBeenCalledTimes(1);
    });
});
