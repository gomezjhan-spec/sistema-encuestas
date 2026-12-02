export function validateProduct(body) {
  const name=typeof body?.name==='string'?body.name.trim():'';
  const description=typeof body?.description==='string'?body.description.trim():'';
  const price=Number(body?.price);
  const stock=Number(body?.stock);
  if(!name||name.length>120||description.length>500||body.price===null||body.price===''||!Number.isFinite(price)||price<0||price>99999999.99||Math.abs(price*100-Math.round(price*100))>0.000001||body.stock===null||body.stock===''||!Number.isInteger(stock)||stock<0||stock>1000000) throw new Error('Datos inválidos: nombre, precio y existencias son obligatorios.');
  return {name,description,price,stock};
}
export function parseId(value) {
  if(!/^\d+$/.test(value)||!Number.isSafeInteger(Number(value))||Number(value)<1) throw new Error('Identificador inválido.');
  return Number(value);
}
