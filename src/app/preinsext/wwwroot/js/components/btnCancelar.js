class btnCancelar {
    
    constructor() {

        this.initEvents();
    }

    initEvents() {
        const items = document.querySelectorAll('.btn-cancelar');

        items.forEach(item => {
            item.addEventListener('click', e => {
                e.preventDefault();

                const url = item.dataset.href;

                if (confirm(window.translations.confirmarSalida)) {
                    window.location.href = url;
                }
            });
        });
    }
}

if (typeof module !== 'undefined') {
    module.exports = btnCancelar;
}
