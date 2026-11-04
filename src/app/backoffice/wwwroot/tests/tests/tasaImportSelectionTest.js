function loadScript() {
    jest.resetModules();
    delete require.cache[require.resolve('../../js/pages/tasas/importSelection')];
    require('../../js/pages/tasas/importSelection');
}

function waitReady() {
    return new Promise((resolve) => setTimeout(resolve, 0));
}

function buildHtml() {
    document.body.innerHTML = `
        <input id="select-all-tasas" type="checkbox">
        <input class="tasa-selection" type="checkbox" value="first">
        <input class="tasa-selection" type="checkbox" value="second">
        <input class="tasa-selection" type="checkbox" value="blocked" disabled>
        <select id="concepto-presupuesto" name="concepto_presupuesto">
            <option value=""></option>
            <option value="MATRICULA">Tuition</option>
        </select>
        <select id="ambito-presupuesto" name="ambito_presupuesto">
            <option value=""></option>
            <option value="CEFE">CEFE</option>
        </select>
        <button id="import-selected-tasas" disabled>Import</button>
    `;
}

describe('UXXI fee import selection', () => {
    beforeEach(() => {
        buildHtml();
    });

    test('enables individual selection and reflects partial state', async () => {
        loadScript();
        await waitReady();

        const selections = document.querySelectorAll('.tasa-selection:not(:disabled)');
        selections[0].click();

        expect(document.getElementById('import-selected-tasas').disabled).toBe(true);
        document.getElementById('concepto-presupuesto').value = 'MATRICULA';
        document.getElementById('concepto-presupuesto').dispatchEvent(new Event('change'));
        expect(document.getElementById('import-selected-tasas').disabled).toBe(true);
        document.getElementById('ambito-presupuesto').value = 'CEFE';
        document.getElementById('ambito-presupuesto').dispatchEvent(new Event('change'));
        expect(document.getElementById('import-selected-tasas').disabled).toBe(false);
        expect(document.getElementById('select-all-tasas').checked).toBe(false);
        expect(document.getElementById('select-all-tasas').indeterminate).toBe(true);
    });

    test('selects and clears all enabled candidates without touching blocked rows', async () => {
        loadScript();
        await waitReady();

        const selectAll = document.getElementById('select-all-tasas');
        const enabled = document.querySelectorAll('.tasa-selection:not(:disabled)');
        const blocked = document.querySelector('.tasa-selection:disabled');
        document.getElementById('concepto-presupuesto').value = 'MATRICULA';
        document.getElementById('ambito-presupuesto').value = 'CEFE';

        selectAll.click();
        expect(Array.from(enabled).every((checkbox) => checkbox.checked)).toBe(true);
        expect(blocked.checked).toBe(false);
        expect(document.getElementById('import-selected-tasas').disabled).toBe(false);

        selectAll.click();
        expect(Array.from(enabled).every((checkbox) => !checkbox.checked)).toBe(true);
        expect(document.getElementById('import-selected-tasas').disabled).toBe(true);
    });

    test('disables import again when either classification is cleared', async () => {
        loadScript();
        await waitReady();

        document.querySelector('.tasa-selection:not(:disabled)').click();
        const concept = document.getElementById('concepto-presupuesto');
        const scope = document.getElementById('ambito-presupuesto');
        concept.value = 'MATRICULA';
        scope.value = 'CEFE';
        scope.dispatchEvent(new Event('change'));
        expect(document.getElementById('import-selected-tasas').disabled).toBe(false);

        concept.value = '';
        concept.dispatchEvent(new Event('change'));
        expect(document.getElementById('import-selected-tasas').disabled).toBe(true);
    });
});
