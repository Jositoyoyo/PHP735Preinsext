class accesoJs 
{
    constructor() {
        this.form = $('#login-form');
        if (!this.form.length) {
            return;
        }

        // Sensible selectors to find the campo de documento y el número
        this.tipoDocumento = this.form.find('select[name$="[tipoDocumento]"], input[name$="[tipoDocumento]"], #tipoDocumento');
        this.numDocumento = this.form.find('input[name$="[numDocumento]"], #numDocumento');
        this.aceptoPolitica = this.form.find('input[name$="[aceptoPolitica]"], #aceptoPolitica');
        this.loginButton = $('#login_button');

        // Bind handlers
        this.toggleButton = this.toggleButton.bind(this);
        this.tipoDocumento.on('change input', this.toggleButton);
        this.numDocumento.on('input change', this.toggleButton);
        this.aceptoPolitica.on('change', this.toggleButton);

        // Submit on click when enabled
        this.loginButton.on('click', () => {
            if (!this.loginButton.prop('disabled')) {
                this.form.trigger('submit');
            }
        });

        // Initial state
        this.toggleButton();
    }

    toggleButton() {
        
        const tipoVal = this.tipoDocumento.val();
        const numVal = (this.numDocumento.val() || '').trim();
        const aceptaPolitica = this.aceptoPolitica.is(':checked');
        const isValid = tipoVal && tipoVal !== '' && numVal !== '' && aceptaPolitica;

        this.loginButton.prop('disabled', !isValid);
    }
    
}

if (typeof module !== 'undefined') {
    module.exports = accesoJs;
}
