class seleccionarCursoCuceJs {

  constructor() {
    this.$form           = $("#form");
    this.$btnCurso       = $(".btn-curso");
    this.$btnOtraFecha   = $("#btn_otra_fecha");

    this.$otraFecha      = $("#otra_fecha");
    this.$otraFini       = $("#otra_fini");
    this.$otraFfin       = $("#otra_ffin");

    this.$errorFechas    = $("#error_fechas");

    this.$inputCurso     = this.getOrCreateCursoInput();

    this.events();
  }


  events() {

    this.$btnCurso.on("click", (e) => this.seleccionarCurso(e));
    this.$otraFecha.on("change", () => this.toggleOtraFecha());

  }

  /**
   * Evita crear múltiples inputs hidden
   */
  getOrCreateCursoInput() {
    let $input = this.$form.find('input[name="curso_codnum"]');

    if (!$input.length) {
      $input = $('<input>', {
        type: 'hidden',
        name: 'curso_codnum'
      }).appendTo(this.$form);
    }

    return $input;
  }

  /**
   * Selección de curso
   */
  seleccionarCurso(e) {

    const $btn = $(e.currentTarget);

    // reset botones
    this.$btnCurso
      .removeClass("btn-primary")
      .addClass("btn-secondary");

    // marcar seleccionado
    $btn
      .removeClass("btn-secondary")
      .addClass("btn-primary");

    // guardar valor
    this.$inputCurso.val($btn.data("value"));

    // reset otra fecha
    this.$otraFecha.prop("checked", false);
    this.toggleOtraFecha();

    this.submit();
  }

  /**
   * Toggle otra fecha
   */
  toggleOtraFecha() {

    const enabled = this.$otraFecha.is(":checked");

    this.$otraFini
      .prop("disabled", !enabled)
      .prop("required", enabled)
      .val("");

    this.$otraFfin
      .prop("disabled", !enabled)
      .prop("required", enabled)
      .val("");

    this.$btnOtraFecha
      .prop("disabled", !enabled)
      .toggle(enabled);

    this.$errorFechas.hide();
  }

  submit() {
    this.$form.submit();
  }

}

if (typeof module !== 'undefined') {
  module.exports = seleccionarCursoCuceJs;
}
