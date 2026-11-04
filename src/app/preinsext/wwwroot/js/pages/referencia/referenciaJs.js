class referenciaJs {

  constructor() 
  {
    this.btns = $(".btn");
    this.btn_recordar = $("#btn_recordar");
    this.btn_preins = $("#btn-nueva-preinscripcion");
    this.alertas = $("#alertas");
    this.events();
  }

  events() {

    // ✅ usar arrow function (this = clase)
    this.btn_recordar.on("click", () => {
      if (window.confirm(window.translations.confirmReferencia)) {
        this.recordarReferencia();
      }
    });

    // ✅ mantener function normal (this = botón)
    this.btn_preins.on("click", function () {
      if (window.confirm(window.translations.nuevaSolicitud)) 
      {
        window.location.href = window.routes.nuevaSolicitudUrl;
      }
    });
  }

  async recordarReferencia() 
  {
    
    this.btns.prop("disabled", true);

    try {
      const $response = await postAjax(window.routes.recordarReferenciaUrl, {}, { dataType: "json" });
      alert($response);
    } catch (error) {
      handleAjaxError(error);
    } finally {
      this.btns.prop("disabled", false);
    }

  }

}

if (typeof module !== 'undefined') {
  module.exports = referenciaJs;
}
