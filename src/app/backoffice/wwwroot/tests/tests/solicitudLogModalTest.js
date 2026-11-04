function loadLogModalScript() {
    jest.resetModules();
    delete require.cache[require.resolve('../../js/pages/solicitudes/gestion/logModal')];
    require('../../js/pages/solicitudes/gestion/logModal');
}

function waitReady() {
    return new Promise((resolve) => {
        setTimeout(resolve, 0);
    });
}

function waitFetch() {
    return new Promise((resolve) => {
        setTimeout(resolve, 0);
    }).then(() => new Promise((resolve) => {
        setTimeout(resolve, 0);
    }));
}

function buildModalHtml() {
    document.body.innerHTML = `
        <button id="btnOpenLog" data-log-url="/solicitudes/10/log"></button>
        <div id="solicitudLogModal"></div>
        <div id="solicitudLogLoading" class="d-none">Loading</div>
        <div id="solicitudLogEmpty" class="d-none">Empty</div>
        <div id="solicitudLogError" class="d-none">Default error</div>
        <div id="solicitudLogTableWrapper" class="d-none">
            <table><tbody id="solicitudLogTableBody"></tbody></table>
        </div>
    `;
}

describe('solicitud log modal', () => {
    let showMock;

    beforeEach(() => {
        document.body.innerHTML = '';
        showMock = jest.fn();
        global.bootstrap = {
            Modal: jest.fn(function () {
                return { show: showMock };
            })
        };
        global.fetch = jest.fn();
    });

    afterEach(() => {
        delete global.bootstrap;
        delete global.fetch;
    });

    test('abre la modal y carga el historial', async () => {
        buildModalHtml();
        global.fetch.mockResolvedValue({
            ok: true,
            json: () => Promise.resolve({
                success: true,
                items: [
                    {
                        fecha: '01/07/2026 10:30',
                        estadoAnterior: 'PEN',
                        estadoNuevo: 'ADM',
                        usuario: 'admin',
                        observaciones: 'Observacion'
                    }
                ]
            })
        });

        loadLogModalScript();
        await waitReady();
        document.getElementById('btnOpenLog').click();
        await waitFetch();

        expect(showMock).toHaveBeenCalled();
        expect(global.fetch).toHaveBeenCalledWith('/solicitudes/10/log', {
            headers: { Accept: 'application/json' }
        });
        expect(document.querySelectorAll('#solicitudLogTableBody tr')).toHaveLength(1);
        expect(document.getElementById('solicitudLogTableBody').textContent).toContain('ADM');
        expect(document.getElementById('solicitudLogTableWrapper').classList.contains('d-none')).toBe(false);
    });

    test('muestra estado vacio cuando no hay cambios', async () => {
        buildModalHtml();
        global.fetch.mockResolvedValue({
            ok: true,
            json: () => Promise.resolve({ success: true, items: [] })
        });

        loadLogModalScript();
        await waitReady();
        document.getElementById('btnOpenLog').click();
        await waitFetch();

        expect(document.getElementById('solicitudLogEmpty').classList.contains('d-none')).toBe(false);
        expect(document.getElementById('solicitudLogTableWrapper').classList.contains('d-none')).toBe(true);
    });

    test('muestra error cuando falla la peticion', async () => {
        buildModalHtml();
        global.fetch.mockRejectedValue(new Error('Error remoto'));

        loadLogModalScript();
        await waitReady();
        document.getElementById('btnOpenLog').click();
        await waitFetch();

        expect(document.getElementById('solicitudLogError').classList.contains('d-none')).toBe(false);
        expect(document.getElementById('solicitudLogError').textContent).toBe('Error remoto');
    });

    test('no falla si no existe el boton', async () => {
        expect(() => {
            loadLogModalScript();
        }).not.toThrow();
        await waitReady();
    });
});
