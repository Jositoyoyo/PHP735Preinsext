(function () {
    'use strict';

    var form = document.querySelector('[data-tipo-curso-form]');
    if (!form) {
        return;
    }
    var tipo = form.querySelector('[data-tipo-curso-tipo]');
    var codigo = form.querySelector('[data-tipo-curso-codigo]');
    if (!tipo || !codigo) {
        return;
    }

    tipo.addEventListener('change', function () {
        if (!tipo.value) {
            codigo.value = '';
            codigo.disabled = true;
            return;
        }

        var nombre = tipo.options[tipo.selectedIndex].textContent || '';
        var palabras = nombre.normalize('NFD').replace(/[\u0300-\u036f]/g, '').match(/[A-Za-z0-9]+/g) || [];
        codigo.value = palabras.slice(0, 4).map(function (palabra) {
            return palabra.charAt(0).toUpperCase();
        }).join('');
        codigo.disabled = false;
    });
}());
