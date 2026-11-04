class homeJs 
{

    constructor() 
    {
        this.btn_nueva_preinscripcion = $('#btn-nueva-preinscripcion');
    }

    events() 
    {
        this.btn_nueva_preinscripcion.on('click', (e) => 
        {
            if(!window.confirm(window.translations.borrarSesionAnterior))
            {
                e.preventDefault();
            }
        });
    }

    }

if (typeof module !== 'undefined') {
    module.exports = homeJs;
}
