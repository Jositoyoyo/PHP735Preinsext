class seleccionarCursoCefeJs 
{
    constructor() 
    {
        this.form = $("#form");
        this.btnCurso = $(".btn-curso");
        this.cursos = $("#cursos-cards");
        this.events();
    }

    events() 
    {
        this.btnCurso.on("click", (e) => {
            this.seleccionarCurso(e);
        });

    }

    seleccionarCurso(e)
    {
        
        const btn = $(e.currentTarget);
        btn.removeClass("btn-secondary");
        btn.addClass("btn-primary");
        const value = btn.attr("data-value");
        let input = $('<input>', {type: 'hidden', name: 'curso_codnum'}).appendTo(this.form);
        input.val(value);
        this.form.submit();

    }
 
}

if (typeof module !== 'undefined') {
    module.exports = seleccionarCursoCefeJs;
}
