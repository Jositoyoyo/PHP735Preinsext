function loadScript() {
    jest.resetModules();
    delete require.cache[require.resolve('../../js/pages/presupuestos/detail/draftLines')];
    require('../../js/pages/presupuestos/detail/draftLines');
}

function waitReady() {
    return new Promise((resolve) => setTimeout(resolve, 0));
}

function rateOptions() {
    return `
        <option value="">Select</option>
        <option value="20" data-concept="MATRICULA" data-price="10.00">Course</option>
        <option value="21" data-concept="ALOJAMIENTO" data-price="5.00">Room</option>
    `;
}

function buildHtml() {
    document.body.innerHTML = `
        <div id="presupuesto-draft-lines" data-next-index="1" data-delete-confirm="Confirm" data-rate-duplicate="Duplicate">
            <table><tbody data-lines-container>
                <tr data-line-row data-persisted="1">
                    <td><button type="button" data-line-drag-handle aria-grabbed="false">Move</button></td>
                    <td data-line-position>1</td>
                    <td><input name="lineas[0][id]" value="10"><input data-delete-input name="lineas[0][_delete]" value="0"></td>
                    <td><select name="lineas[0][tasaId]" data-rate-select>${rateOptions()}</select></td>
                    <td><input data-line-concept><input data-line-price></td>
                    <td><input name="lineas[0][cantidad]" value="1" data-line-quantity><button type="button" data-delete-line>Delete</button></td>
                </tr>
            </tbody></table>
        </div>
        <template id="presupuesto-new-line-template">
            <tr data-line-row data-persisted="0">
                <td><button type="button" data-line-drag-handle aria-grabbed="false">Move</button></td>
                <td data-line-position></td>
                <td><select data-line-field="tasaId" data-rate-select>${rateOptions()}</select></td>
                <td><input data-line-concept><input data-line-price></td>
                <td><input data-line-field="cantidad" value="1" data-line-quantity><button type="button" data-delete-line>Delete</button></td>
            </tr>
        </template>
        <button id="presupuesto-add-line" type="button">Add</button>
        <span data-budget-subtotal>0.00</span>
        <span data-budget-total>0.00</span>
    `;
}

describe('draft quote lines', () => {
    beforeEach(() => {
        buildHtml();
        window.confirm = jest.fn(() => true);
    });

    test('adds rows with monotonic indexes and only current editable fields', async () => {
        loadScript();
        await waitReady();
        const add = document.getElementById('presupuesto-add-line');
        add.click();
        add.click();

        expect(document.querySelector('select[name="lineas[1][tasaId]"]')).not.toBeNull();
        expect(document.querySelector('input[name="lineas[2][cantidad]"]')).not.toBeNull();
        expect(document.querySelectorAll('tr[data-persisted="0"] [name]')).toHaveLength(4);
        expect(document.body.innerHTML).not.toContain('[descripcion]');
        expect(document.body.innerHTML).not.toContain('[precioUnitario]');
    });

    test('fills and clears values from selected rate data', async () => {
        loadScript();
        await waitReady();
        const select = document.querySelector('[data-rate-select]');
        select.value = '20';
        select.dispatchEvent(new Event('change', { bubbles: true }));
        const row = select.closest('[data-line-row]');
        expect(row.querySelector('[data-line-concept]').value).toBe('MATRICULA');
        expect(row.querySelector('[data-line-price]').value).toBe('10.00');

        select.value = '';
        select.dispatchEvent(new Event('change', { bubbles: true }));
        expect(row.querySelector('[data-line-concept]').value).toBe('');
        expect(row.querySelector('[data-line-price]').value).toBe('');
    });

    test('marks duplicate rates invalid and releases them after deletion', async () => {
        loadScript();
        await waitReady();
        document.getElementById('presupuesto-add-line').click();
        const selects = document.querySelectorAll('[data-rate-select]');
        selects.forEach((select) => {
            select.value = '20';
            select.dispatchEvent(new Event('change', { bubbles: true }));
        });
        expect(selects[0].validationMessage).toBe('Duplicate');
        expect(selects[1].validationMessage).toBe('Duplicate');

        selects[1].closest('[data-line-row]').querySelector('[data-delete-line]').click();
        expect(selects[0].validationMessage).toBe('');
    });

    test('marks a persisted row only after confirmation', async () => {
        window.confirm = jest.fn(() => false);
        loadScript();
        await waitReady();
        const row = document.querySelector('tr[data-persisted="1"]');
        row.querySelector('[data-delete-line]').click();
        expect(row.hidden).toBe(false);
        window.confirm.mockReturnValue(true);
        row.querySelector('[data-delete-line]').click();
        expect(row.hidden).toBe(true);
        expect(row.querySelector('[data-delete-input]').value).toBe('1');
    });

    test('moves rows with the keyboard and keeps the row fields together', async () => {
        loadScript();
        await waitReady();
        document.getElementById('presupuesto-add-line').click();

        const container = document.querySelector('[data-lines-container]');
        const persistedRow = container.querySelector('[data-persisted="1"]');
        const newRow = container.querySelector('[data-persisted="0"]');
        const newSelect = newRow.querySelector('[data-rate-select]');
        newSelect.value = '21';
        newSelect.dispatchEvent(new Event('change', { bubbles: true }));

        const handle = newRow.querySelector('[data-line-drag-handle]');
        handle.focus();
        handle.dispatchEvent(new KeyboardEvent('keydown', {
            bubbles: true,
            key: 'ArrowUp'
        }));

        expect(container.firstElementChild).toBe(newRow);
        expect(newRow.querySelector('[data-line-position]').textContent).toBe('1');
        expect(persistedRow.querySelector('[data-line-position]').textContent).toBe('2');
        expect(newRow.querySelector('[data-rate-select]').value).toBe('21');
        expect(document.activeElement).toBe(handle);
    });

    test('does not move the first row up or the last row down', async () => {
        loadScript();
        await waitReady();
        document.getElementById('presupuesto-add-line').click();

        const container = document.querySelector('[data-lines-container]');
        const firstRow = container.querySelector('[data-line-row]');
        const lastRow = container.querySelector('[data-line-row]:last-child');
        const firstHandle = firstRow.querySelector('[data-line-drag-handle]');
        const lastHandle = lastRow.querySelector('[data-line-drag-handle]');

        firstHandle.dispatchEvent(new KeyboardEvent('keydown', {
            bubbles: true,
            key: 'ArrowUp'
        }));
        lastHandle.dispatchEvent(new KeyboardEvent('keydown', {
            bubbles: true,
            key: 'ArrowDown'
        }));

        expect(container.firstElementChild).toBe(firstRow);
        expect(container.lastElementChild).toBe(lastRow);
        expect(firstRow.querySelector('[data-line-position]').textContent).toBe('1');
        expect(lastRow.querySelector('[data-line-position]').textContent).toBe('2');
    });

    test('moves rows with the pointer and ignores hidden deleted rows', async () => {
        loadScript();
        await waitReady();
        const add = document.getElementById('presupuesto-add-line');
        add.click();
        add.click();

        const container = document.querySelector('[data-lines-container]');
        const persistedRow = container.querySelector('[data-persisted="1"]');
        persistedRow.querySelector('[data-delete-line]').click();
        const activeRows = container.querySelectorAll('[data-line-row]:not([hidden])');
        const firstNewRow = activeRows[0];
        const secondNewRow = activeRows[1];
        const handle = secondNewRow.querySelector('[data-line-drag-handle]');

        document.elementFromPoint = jest.fn(() => firstNewRow);
        firstNewRow.getBoundingClientRect = jest.fn(() => ({ top: 0, height: 100 }));
        const pointerDown = new Event('pointerdown', { bubbles: true, cancelable: true });
        Object.defineProperties(pointerDown, {
            button: { value: 0 },
            pointerId: { value: 7 },
            pointerType: { value: 'touch' }
        });
        handle.dispatchEvent(pointerDown);

        const pointerMove = new Event('pointermove', { bubbles: true, cancelable: true });
        Object.defineProperties(pointerMove, {
            clientX: { value: 10 },
            clientY: { value: 10 },
            pointerId: { value: 7 }
        });
        document.dispatchEvent(pointerMove);

        expect(Array.from(container.querySelectorAll('[data-line-row]'))
            .filter((row) => !row.hidden)[0]).toBe(secondNewRow);
        expect(secondNewRow.querySelector('[data-line-position]').textContent).toBe('1');
        expect(firstNewRow.querySelector('[data-line-position]').textContent).toBe('2');

        const pointerUp = new Event('pointerup', { bubbles: true });
        Object.defineProperty(pointerUp, 'pointerId', { value: 7 });
        document.dispatchEvent(pointerUp);
        expect(handle.getAttribute('aria-grabbed')).toBe('false');
        expect(secondNewRow.classList.contains('presupuesto-line-dragging')).toBe(false);
    });

    test('recalculates subtotal and total when lines or quantities change', async () => {
        loadScript();
        await waitReady();

        const firstSelect = document.querySelector('[data-rate-select]');
        const firstQuantity = document.querySelector('[data-line-quantity]');
        firstSelect.value = '20';
        firstSelect.dispatchEvent(new Event('change', { bubbles: true }));
        firstQuantity.value = '2';
        firstQuantity.dispatchEvent(new Event('input', { bubbles: true }));
        expect(document.querySelector('[data-budget-subtotal]').textContent).toBe('20.00');
        expect(document.querySelector('[data-budget-total]').textContent).toBe('20.00');

        document.getElementById('presupuesto-add-line').click();
        const newRow = document.querySelector('tr[data-persisted="0"]');
        const newSelect = newRow.querySelector('[data-rate-select]');
        const newQuantity = newRow.querySelector('[data-line-quantity]');
        newSelect.value = '21';
        newSelect.dispatchEvent(new Event('change', { bubbles: true }));
        newQuantity.value = '3';
        newQuantity.dispatchEvent(new Event('input', { bubbles: true }));
        expect(document.querySelector('[data-budget-total]').textContent).toBe('35.00');

        newRow.querySelector('[data-delete-line]').click();
        expect(document.querySelector('[data-budget-subtotal]').textContent).toBe('20.00');

        firstSelect.closest('[data-line-row]').querySelector('[data-delete-line]').click();
        expect(document.querySelector('[data-budget-total]').textContent).toBe('0.00');
    });

    test('does nothing safely outside a draft page', async () => {
        document.body.innerHTML = '';
        expect(() => loadScript()).not.toThrow();
        await waitReady();
    });
});
