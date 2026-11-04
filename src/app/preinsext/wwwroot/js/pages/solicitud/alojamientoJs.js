class alojamientoJs {

  constructor() {
    this.$alojCheck     = $("#form_aloj_check");
    this.$alojNoCheck   = $("#form_aloj_no_check");
    this.$btnSubmit     = $("#btn_submit");
    this.$divAloj       = $("#div_alojamiento");

    this.$alojTipo      = $("#form_aloj_tipo");
    this.$inputFini     = $("#form_aloj_fini");
    this.$inputFfin     = $("#form_aloj_ffin");
    this.$inputAlojFam  = $("#form_aloj_familia");

    this.$errorFechas   = $("#error_fechas");
    this.$form          = $("#form");

    this.$fields = this.$alojTipo.add(this.$inputFini).add(this.$inputFfin);

    this.events();
    this.toggleFields(); // estado inicial
  }

  events() {

    this.$alojCheck.on("change", () => {
      this.onSelectAloj(true);
    });

    this.$alojNoCheck.on("change", () => {
      this.onSelectAloj(false);
    });


  }

  onSelectAloj(isAlojamiento) {

    this.$alojCheck.prop("checked", isAlojamiento);
    this.$alojNoCheck.prop("checked", !isAlojamiento);
    this.toggleFields();
  }

  toggleFields() {

    const enabled = this.$alojCheck.is(":checked");

    this.$fields.prop("disabled", !enabled);

    if (!enabled) {
      this.resetFields();
      this.$divAloj.hide();
      this.setRequired(false);
    } else {
      this.$divAloj.show();
      this.setRequired(true);
    }
  }

  setRequired(required) {
    this.$alojTipo.prop("required", required);
    this.$inputFini.prop("required", required);
    this.$inputFfin.prop("required", required);
  }

  resetFields() {
    this.$alojTipo.prop("selectedIndex", 0);
    this.$inputFini.val("");
    this.$inputFfin.val("");
    this.$inputAlojFam.prop("checked", false);
  }

}

if (typeof module !== 'undefined') {
  module.exports = alojamientoJs;
}
