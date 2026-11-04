const receipts = require('../../js/pages/solicitudes/form/recibos.js');

function response(body, ok = true) {
  return Promise.resolve({ ok, json: () => Promise.resolve(body), headers: { get: () => 'application/json' } });
}

describe('solicitud receipts', () => {
  beforeEach(() => {
    document.body.innerHTML = `<p id="foreign">Contenido de la ficha</p><div id="solicitud-recibos" data-recibos-url="/r" data-none-label="Recibo no emitido" data-paid-label="Pagada" data-pending-label="Pendiente" data-reference-label="Referencia" data-issued-at-label="Fecha de emisión" data-amount-label="Importe" data-collected-at-label="Fecha de cobro" data-collected-amount-label="Importe cobrado" data-payment-method-label="Medio de pago" data-card-label="Tarjeta" data-bank-transfer-label="Transferencia bancaria" data-download-label="Descargar" data-letter-error="Error carta"><p data-recibos-loading></p><div data-recibos-content hidden></div><div data-recibos-error hidden><span data-recibos-error-message></span><button data-recibos-retry></button></div></div>`;
  });

  test('is safe when block is absent', () => expect(receipts.init(null, jest.fn())).toBeNull());

  test('renders empty and multiple independent receipts', async () => {
    const fetch = jest.fn(() => response({ success: true, items: [{ reference:'R2',status:'PENDING_PAYMENT',issuedAt:'2026-08-02',amount:'-10.00',collectedAt:null,collectedAmount:null,paymentMethod:null,letterUrl:null },{ reference:'R1',status:'PAID',issuedAt:'2026-08-01',amount:'10.00',collectedAt:'2026-08-01',collectedAmount:'10.00',paymentMethod:'CARD',letterUrl:'/letter' }] }));
    await receipts.init(document.getElementById('solicitud-recibos'), fetch).ready;
    expect(document.querySelectorAll('article')).toHaveLength(2); expect(document.body.textContent).toContain('Pagada'); expect(document.querySelectorAll('button.btn-primary')).toHaveLength(1);
    expect(document.querySelectorAll('.bi-currency-euro')).toHaveLength(2);
    expect(document.querySelector('.recibo-card .gestion-grid')).not.toBeNull();
  });

  test('shows error and retries without replacing foreign content', async () => {
    const fetch=jest.fn().mockImplementationOnce(() => response({success:false,message:'No disponible'},false)).mockImplementation(() => response({success:true,items:[]}));
    const instance=receipts.init(document.getElementById('solicitud-recibos'),fetch); await instance.ready;
    document.querySelector('[data-recibos-retry]').click(); await new Promise(resolve => setTimeout(resolve, 0));
    expect(fetch).toHaveBeenCalledTimes(2); expect(document.body.textContent).toContain('Recibo no emitido');
    expect(document.getElementById('foreign').textContent).toBe('Contenido de la ficha');
  });

  test('keeps retry available after repeated errors', async () => {
    const fetch=jest.fn(() => response({success:false,message:'Sigue sin estar disponible'},false));
    const instance=receipts.init(document.getElementById('solicitud-recibos'),fetch); await instance.ready;
    document.querySelector('[data-recibos-retry]').click(); await new Promise(resolve => setTimeout(resolve,0));
    expect(fetch).toHaveBeenCalledTimes(2); expect(document.querySelector('[data-recibos-error]').hidden).toBe(false); expect(document.getElementById('foreign')).not.toBeNull();
  });

  test('downloads a PDF blob and revokes its temporary URL', async () => {
    const error=document.createElement('p'); error.hidden=true;
    const blob=new Blob(['%PDF-test'],{type:'application/pdf'});
    const fetch=jest.fn(() => Promise.resolve({ok:true,headers:{get:name => name==='Content-Type'?'application/pdf':'attachment; filename="letter.pdf"'},blob:() => Promise.resolve(blob)}));
    URL.createObjectURL=jest.fn(() => 'blob:test'); URL.revokeObjectURL=jest.fn();
    const click=jest.spyOn(HTMLAnchorElement.prototype,'click').mockImplementation(() => {});
    await receipts.downloadLetter('/letter',error,fetch);
    expect(click).toHaveBeenCalled(); expect(URL.revokeObjectURL).toHaveBeenCalledWith('blob:test'); expect(error.hidden).toBe(true);
    click.mockRestore();
  });
});
