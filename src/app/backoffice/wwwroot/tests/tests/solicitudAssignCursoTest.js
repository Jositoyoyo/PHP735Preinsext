const assignment = require('../../js/pages/solicitudes/form/assignCurso.js');

function response(body, ok) {
    return Promise.resolve({ok: ok !== false, json: () => Promise.resolve(body)});
}

describe('solicitud course assignment', () => {
    beforeEach(() => {
        document.body.innerHTML = '<button data-curso-codnum-toggle aria-expanded="false"></button>' +
            '<div data-curso-codnum-group hidden><select data-curso-codnum-input><option value="">Select</option><option value="99">ABC - 1</option><option value="100">ABC - 2</option></select>' +
            '<button data-curso-codnum-submit data-curso-codnum-url="/curso" data-required-message="Obligatorio"></button>' +
            '<button data-curso-codnum-close></button></div><div data-curso-codnum-error hidden></div>';
    });

    test('opens, focuses, closes and reopens the selector', () => {
        assignment.init(document, jest.fn(), jest.fn());
        const toggle = document.querySelector('[data-curso-codnum-toggle]');
        const group = document.querySelector('[data-curso-codnum-group]');
        const select = document.querySelector('select');
        toggle.click();
        expect(group.hidden).toBe(false);
        expect(document.activeElement).toBe(select);
        document.querySelector('[data-curso-codnum-close]').click();
        expect(group.hidden).toBe(true);
        expect(toggle.hidden).toBe(false);
        toggle.click();
        expect(group.hidden).toBe(false);
    });

    test('requires a selection without sending a request', () => {
        const fetch = jest.fn();
        assignment.init(document, fetch, jest.fn());
        document.querySelector('[data-curso-codnum-submit]').click();
        expect(fetch).not.toHaveBeenCalled();
        expect(document.querySelector('[data-curso-codnum-error]').textContent).toBe('Obligatorio');
    });

    test('sends the selected codnum and reloads after success', async () => {
        const fetch = jest.fn(() => response({success: true}));
        const reload = jest.fn();
        assignment.init(document, fetch, reload);
        document.querySelector('select').value = '100';
        document.querySelector('[data-curso-codnum-submit]').click();
        await new Promise(resolve => setTimeout(resolve, 0));
        expect(fetch).toHaveBeenCalledWith('/curso', expect.objectContaining({body: '{"cursoCodnum":"100"}'}));
        expect(reload).toHaveBeenCalled();
    });

    test('shows server errors without closing the selector', async () => {
        assignment.init(document, jest.fn(() => response({success: false, message: 'No encontrado'}, false)), jest.fn());
        document.querySelector('[data-curso-codnum-toggle]').click();
        document.querySelector('select').value = '99';
        document.querySelector('[data-curso-codnum-submit]').click();
        await new Promise(resolve => setTimeout(resolve, 0));
        expect(document.querySelector('[data-curso-codnum-error]').textContent).toBe('No encontrado');
        expect(document.querySelector('[data-curso-codnum-group]').hidden).toBe(false);
        expect(document.querySelector('[data-curso-codnum-submit]').disabled).toBe(false);
    });
});
