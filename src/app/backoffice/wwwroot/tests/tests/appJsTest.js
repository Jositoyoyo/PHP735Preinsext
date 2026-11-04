describe('backoffice app.js', () => {
    test('carga sin errores', () => {
        expect(() => {
            require('../../js/app');
        }).not.toThrow();
    });
});
