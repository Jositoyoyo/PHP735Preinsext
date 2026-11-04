class datosPersonalesJs
{

    edad_minima = 18;
    fechaMinima = 1900;

    constructor()
    {
        this.form = $("#form");
        this.btnSubmit = $("#btnSubmit");
        this.form_datnacto = $("#form_datnacto");
        this.esMenor = $("#esMenor");
        this.events();
    }

    events()
    {

        if (this.form.length)
        {
            this.form.on("submit", () => {
                this.btnSubmit.attr("disabled", true);
            });
        }

        if (this.form_datnacto.length)
        {
            this.form_datnacto.on("change input", (e) => {
                const fecha = $(e.target).val();
                this.esMenorEdad(fecha);
            });
        }
    }

    esMenorEdad(fecha)
    {
        this.form_datnacto.removeClass("is-invalid");

        if (!fecha)
        {
            return this.esMenor.hide();
        }

        const [anio, mes, dia] = fecha.split("-");
        const fechaNacimiento = new Date(`${anio}-${mes}-${dia}`);
        const fechaActual = new Date();

        if (fechaActual < fechaNacimiento)
        {
            this.form_datnacto.addClass("is-invalid");
            return this.esMenor.hide();
        }

        if (anio < this.fechaMinima) {
            return this.esMenor.hide();
        }

        const edad = fechaActual.getFullYear() - fechaNacimiento.getFullYear();
        const mesDiff = fechaActual.getMonth() - fechaNacimiento.getMonth();
        const diaDiff = fechaActual.getDate() - fechaNacimiento.getDate();

        const isMenor =
            edad < this.edad_minima ||
            (edad === this.edad_minima && (mesDiff < 0 || (mesDiff === 0 && diaDiff < 0)));

        if (isMenor)
        {
            this.form_datnacto.addClass("is-invalid");
            return this.esMenor.show();
        }

        return this.esMenor.hide();
    }
}

if (typeof module !== 'undefined') {
    module.exports = datosPersonalesJs;
}
