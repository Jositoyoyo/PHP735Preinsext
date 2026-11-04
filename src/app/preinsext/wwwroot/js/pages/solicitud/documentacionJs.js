class documentacionJs {

    constructor() 
    {
        this.inputsFile = $('input[type="file"]');
        this.btnCambiarDocumento = $('.btn-cambiar-documento');
        this.btnQuitarDocumento = $('.btn-quitar-documento');
        this.form_doc_dni_action = $('#form_doc_dni_action');
        this.form_doc_autorizacion_action = $('#form_doc_autorizacion_action');
        this.events();
    }

    events() {
        this.inputsFile.on('change', this.onFileChange.bind(this));
        this.btnCambiarDocumento.on('click', this.onCambiarDocumento.bind(this));
        this.btnQuitarDocumento.on('click', this.onQuitarDocumento.bind(this));
    }

    onFileChange(e) {

        const input = $(e.currentTarget);
        const codalf = input.attr('id');
        const button = this.getDocumentoButton(codalf);

        if (!input.val())
        {
            input.removeClass('is-invalid');
            button.hide();
            return;
        }

        const error = this.validateFile(input);
        if (error) {
            alert(error);
            input.val('').addClass('is-invalid');
            button.hide();
            return;
        }

        input.removeClass('is-invalid');
        button.show();
    }

    onCambiarDocumento(e) 
    {
        const button = $(e.currentTarget);
        const codalf = button.attr('codalf');
        const inputFile = $(`input[type="file"][id="${codalf}"]`);
        const btnVerDocumento = $(`#btn_${codalf}`);
        const inputAction = $(`#${codalf}_action`);
        
        inputAction.val('eliminar');
        inputFile.val('').show().removeClass('is-invalid');
        btnVerDocumento.hide();
        button.hide();
    }

    onQuitarDocumento(e) 
    {
        const button = $(e.currentTarget);
        const codalf = button.attr('codalf');
        const inputFile = $(`input[type="file"][id="${codalf}"]`);

        inputFile.val('').removeClass('is-invalid');
        button.hide();
    }

    getDocumentoButton(codalf)
    {
        const btnQuitarDocumento = this.btnQuitarDocumento.filter(`[codalf="${codalf}"]`);

        if (btnQuitarDocumento.length) {
            return btnQuitarDocumento;
        }

        return this.btnCambiarDocumento.filter(`[codalf="${codalf}"]`);
    }

    validateFile(input)
    {
        const file = input[0].files && input[0].files.length ? input[0].files[0] : null;

        if (!file) {
            return null;
        }

        const allowedTypes = this.getAllowedTypes(input.attr('allow'));
        const extension = this.getFileExtension(file.name);

        if (allowedTypes.length && allowedTypes.indexOf(extension) === -1) {
            return this.translate('archivoFormatoNoPermitido', {
                formatos: allowedTypes.join(', ')
            });
        }

        const maxSize = this.getMaxSize(input.attr('size'));
        if (maxSize > 0 && file.size > maxSize) {
            return this.translate('archivoTamanoNoPermitido', {
                tamano: this.formatBytes(maxSize)
            });
        }

        return null;
    }

    getAllowedTypes(value)
    {
        if (!value) {
            return [];
        }

        return value
            .toLowerCase()
            .split(/[\s,;|]+/)
            .map((type) => type.replace(/^\./, '').trim())
            .filter((type) => type.length > 0);
    }

    getFileExtension(fileName)
    {
        const parts = String(fileName || '').split('.');
        return parts.length > 1 ? parts.pop().toLowerCase() : '';
    }

    getMaxSize(value)
    {
        const maxSize = parseInt(value, 10);
        return isNaN(maxSize) ? 0 : maxSize;
    }

    formatBytes(bytes)
    {
        if (bytes >= 1048576) {
            return `${Math.round((bytes / 1048576) * 10) / 10} MB`;
        }

        if (bytes >= 1024) {
            return `${Math.round((bytes / 1024) * 10) / 10} KB`;
        }

        return `${bytes} bytes`;
    }

    translate(key, params)
    {
        const translations = window.translations || {};
        let message = translations[key] || '';

        Object.keys(params || {}).forEach((param) => {
            message = message.replace(`%${param}%`, params[param]);
        });

        return message;
    }
}

if (typeof module !== 'undefined') {
    module.exports = documentacionJs;
}
