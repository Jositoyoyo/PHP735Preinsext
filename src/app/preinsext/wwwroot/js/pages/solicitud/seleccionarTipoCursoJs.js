class seleccionarTipoCursoJs 
{
    constructor(options = {}) 
    {
        this.TipoCodnum = options.TipoCodnum;
        this.form = $("#form");
        this.btnTipoCurso = $(".btn-tipo-curso");
        this.init();
    }

    init() 
    {
        this.btnTipoCurso.on('click', this.seleccionarTipoCurso.bind(this));
    }

    seleccionarTipoCurso(e)
    {
        if (this.TipoCodnum) 
        {
            if(!window.confirm(window.translations.cambiarTipoCurso))
            {
                return;
            }
        }
        const value = $(e.currentTarget).data('value');
        const input = $('<input>', {type: 'hidden', name: 'tipo_codnum'}).appendTo(this.form);
        input.val(value);
        this.form.submit();
    }
}

if (typeof module !== 'undefined') {
    module.exports = seleccionarTipoCursoJs;
}
