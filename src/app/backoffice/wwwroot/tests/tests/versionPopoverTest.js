const initializeVersionPopovers = require('../../js/components/versionPopover');

describe('version popover', () => {
    beforeEach(() => {
        document.body.innerHTML = `
            <button
                data-version-popover
                data-version-content="version-content"
                data-version-title="Version 20260826"
            >20260826</button>
            <div id="version-content"><p>Commit seguro</p></div>
        `;
    });

    test('initializes an accessible Bootstrap popover with the rendered content', () => {
        const popover = jest.fn();

        const initialized = initializeVersionPopovers(document, { Popover: popover });

        expect(initialized).toBe(1);
        expect(popover).toHaveBeenCalledTimes(1);
        expect(popover.mock.calls[0][1]).toEqual(expect.objectContaining({
            content: '<p>Commit seguro</p>',
            customClass: 'version-popover',
            html: true,
            sanitize: true,
            title: 'Version 20260826',
            trigger: 'focus'
        }));
    });

    test('does not initialize the same trigger twice', () => {
        const popover = jest.fn();
        const bootstrapApi = { Popover: popover };

        initializeVersionPopovers(document, bootstrapApi);
        const initialized = initializeVersionPopovers(document, bootstrapApi);

        expect(initialized).toBe(0);
        expect(popover).toHaveBeenCalledTimes(1);
    });

    test('is a no-op when Bootstrap is unavailable', () => {
        expect(initializeVersionPopovers(document, null)).toBe(0);
    });
});
