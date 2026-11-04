const assignment = require('../../js/pages/solicitudes/form/assignCurso.js');

function response(body, ok) {
  return Promise.resolve({ok: ok !== false, json: () => Promise.resolve(body)});
}

describe('solicitud course assignment', () => {
  beforeEach(() => {
    document.body.innerHTML = '<input data-curso-codalf-input><button data-curso-codalf-submit data-curso-codalf-url="/curso" data-required-message="Obligatorio"></button><div data-curso-codalf-error hidden></div>';
  });

  test('shows the client validation error without making a request', () => {
    const fetch = jest.fn();
    assignment.init(document, fetch, jest.fn());
    document.querySelector('button').click();
    expect(fetch).not.toHaveBeenCalled();
    expect(document.querySelector('[data-curso-codalf-error]').textContent).toBe('Obligatorio');
  });

  test('initializes safely when DOMContentLoaded supplies an event object', () => {
    expect(() => assignment.init(new Event('DOMContentLoaded'), jest.fn(), jest.fn())).not.toThrow();
  });

  test('reveals and focuses the assignment form when requested', () => {
    document.body.innerHTML = '<button data-curso-codalf-toggle aria-expanded="false"></button><div data-curso-codalf-group hidden><input data-curso-codalf-input><button data-curso-codalf-submit data-curso-codalf-url="/curso"></button><button data-curso-codalf-close></button></div><div data-curso-codalf-error hidden></div>';
    assignment.init(document, jest.fn(), jest.fn());

    const toggle = document.querySelector('[data-curso-codalf-toggle]');
    const group = document.querySelector('[data-curso-codalf-group]');
    const input = document.querySelector('[data-curso-codalf-input]');
    toggle.click();

    expect(toggle.hidden).toBe(true);
    expect(toggle.getAttribute('aria-expanded')).toBe('true');
    expect(group.hidden).toBe(false);
    expect(document.activeElement).toBe(input);
  });

  test('hides the assignment form when closed and allows reopening it', () => {
    document.body.innerHTML = '<button data-curso-codalf-toggle aria-expanded="false" hidden></button><div data-curso-codalf-group><input data-curso-codalf-input><button data-curso-codalf-submit data-curso-codalf-url="/curso"></button><button data-curso-codalf-close></button></div><div data-curso-codalf-error hidden></div>';
    assignment.init(document, jest.fn(), jest.fn());

    const toggle = document.querySelector('[data-curso-codalf-toggle]');
    const group = document.querySelector('[data-curso-codalf-group]');
    const close = document.querySelector('[data-curso-codalf-close]');
    close.click();

    expect(group.hidden).toBe(true);
    expect(toggle.hidden).toBe(false);
    expect(toggle.getAttribute('aria-expanded')).toBe('false');

    toggle.click();
    expect(group.hidden).toBe(false);
    expect(toggle.hidden).toBe(true);
  });

  test('posts the trimmed code and reloads after success', async () => {
    const fetch = jest.fn(() => response({success: true}));
    const reload = jest.fn();
    assignment.init(document, fetch, reload);
    document.querySelector('input').value = ' ABC ';
    document.querySelector('button').click();
    await new Promise(resolve => setTimeout(resolve, 0));
    expect(fetch).toHaveBeenCalledWith('/curso', expect.objectContaining({body: '{"cursoCodalf":"ABC"}'}));
    expect(reload).toHaveBeenCalled();
  });

  test('keeps the error visible when the server rejects the code', async () => {
    assignment.init(document, jest.fn(() => response({success: false, message: 'No encontrado'}, false)), jest.fn());
    document.querySelector('input').value = 'ABC';
    document.querySelector('button').click();
    await new Promise(resolve => setTimeout(resolve, 0));
    expect(document.querySelector('[data-curso-codalf-error]').textContent).toBe('No encontrado');
    expect(document.querySelector('button').disabled).toBe(false);
  });

  test('posts a replacement for an existing course code', async () => {
    document.body.innerHTML = '<button data-curso-codalf-toggle aria-expanded="false"></button><div data-curso-codalf-group hidden><input data-curso-codalf-input value="OLD"><button data-curso-codalf-submit data-curso-codalf-url="/curso"></button></div><div data-curso-codalf-error hidden></div>';
    const fetch = jest.fn(() => response({success: true}));
    const reload = jest.fn();
    assignment.init(document, fetch, reload);

    document.querySelector('[data-curso-codalf-toggle]').click();
    document.querySelector('[data-curso-codalf-input]').value = ' NEW ';
    document.querySelector('[data-curso-codalf-submit]').click();
    await new Promise(resolve => setTimeout(resolve, 0));

    expect(fetch).toHaveBeenCalledWith('/curso', expect.objectContaining({body: '{"cursoCodalf":"NEW"}'}));
    expect(reload).toHaveBeenCalled();
  });
});
