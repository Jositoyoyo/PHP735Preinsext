const esMenorEdad = require('../js/functions/esMenorEdad');

describe('esMenorEdad', () => {
    beforeEach(() => {
        jest.useFakeTimers();
        jest.setSystemTime(new Date('2026-06-10T12:00:00Z'));
    });

    afterEach(() => {
        jest.useRealTimers();
    });

    test('devuelve true si no alcanza la edad minima', () => {
        expect(esMenorEdad('11/06/2008')).toBe(true);
    });

    test('devuelve false si ya alcanza la edad minima', () => {
        expect(esMenorEdad('10/06/2008')).toBe(false);
    });

    test('permite cambiar la edad minima', () => {
        expect(esMenorEdad('10/06/2006', 21)).toBe(true);
    });
});
