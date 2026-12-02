import assert from 'node:assert/strict';
const base=process.env.CATALOG_URL||'http://localhost:3001';
async function call(path,method='GET',body){const r=await fetch(base+path,{method,headers:{'Content-Type':'application/json'},body:body?JSON.stringify(body):undefined});return [r.status,await r.json()];}
assert.deepEqual(await call('/health'),[200,{status:'ok'}]);
const p={name:'Producto CI',description:'Prueba de persistencia',price:42.5,stock:3};
const [status,created]=await call('/api/products','POST',p);assert.equal(status,201);
const id=created.id;const [ls,rows]=await call('/api/products');assert.equal(ls,200);assert.ok(rows.some(r=>r.id===id));
assert.equal((await call('/api/products/'+id,'PUT',{...p,stock:9}))[0],200);
assert.ok((await call('/api/products'))[1].some(r=>r.id===id&&r.stock===9));
assert.equal((await call('/api/products','POST',{...p,price:-1}))[0],400);
assert.equal((await call('/api/products/'+id,'DELETE'))[0],200);
assert.ok(!(await call('/api/products'))[1].some(r=>r.id===id));
console.log('PASS catálogo: salud, creación, consulta, actualización, validación y eliminación');
