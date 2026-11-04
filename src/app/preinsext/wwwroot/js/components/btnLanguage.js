class btnLanguage {
    constructor() {
        this.initEvents();
    }

    initEvents() {
        const items = document.querySelectorAll('.dropdown-item[data-locale]');
        items.forEach(item => {
            item.addEventListener('click', e => {
                e.preventDefault();
                const locale = item.dataset.locale;

                // Redirigir a la misma URL pero con ?locale=xx
                const url = new URL(window.location.href);
                url.searchParams.set('locale', locale);
                window.location.href = url.toString();
            });
        });
    }
}

if (typeof module !== 'undefined') {
    module.exports = btnLanguage;
}
