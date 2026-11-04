function esMenorEdad(fecha, edad_minima = 18) 
{

  const [dia, mes, año] = fecha.split("/");
  const fechaNacimiento = new Date(`${año}-${mes}-${dia}`); // formato aceptado por JS
  const fechaActual     = new Date();

  const edad    = fechaActual.getFullYear() - fechaNacimiento.getFullYear();
  const mesDiff = fechaActual.getMonth() - fechaNacimiento.getMonth();
  const diaDiff = fechaActual.getDate() - fechaNacimiento.getDate();

  if (edad < edad_minima || (edad === edad_minima && (mesDiff < 0 || (mesDiff === 0 && diaDiff < 0)))) 
  {
    return true;
  }

  return false;

}

if (typeof module !== 'undefined') {
  module.exports = esMenorEdad;
}
