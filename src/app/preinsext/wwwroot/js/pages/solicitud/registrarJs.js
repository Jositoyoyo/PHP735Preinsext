class registrarJs
{
    constructor(options = {}) 
    {
        this.form = $("#form");
        this.form_acepto_condiciones = $("#form_acepto_condiciones");
        this.btnRegisrar = $("#btn-registrar");
        this.events();
    }

    events() 
    {
        this.btnRegisrar.on("click", () => {
            this.registarSolicitud();
        });

    }

    registarSolicitud() 
    {
        this.form_acepto_condiciones.removeClass("is-invalid");

        if (!this.form_acepto_condiciones.is(":checked")) 
        {
            alert(window.translations.aceptarCondiciones);
            this.form_acepto_condiciones.addClass("is-invalid");
            return;
        } 


        if(window.confirm(window.translations.enviarSolicitud))
        {
            this.form.submit();
        }
        
    }
    
}

if (typeof module !== 'undefined') {
    module.exports = registrarJs;
}
