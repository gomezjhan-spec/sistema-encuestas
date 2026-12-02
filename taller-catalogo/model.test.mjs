import test from 'node:test';import assert from 'node:assert/strict';import {validateProduct,parseId} from './model.mjs';
const valid={name:'Cuaderno',description:'A5',price:'4500.50',stock:'2'};
test('acepta y normaliza producto',()=>assert.deepEqual(validateProduct(valid),{name:'Cuaderno',description:'A5',price:4500.5,stock:2}));
test('rechaza nombre vacío',()=>assert.throws(()=>validateProduct({...valid,name:'  '})));
test('rechaza precio negativo, vacío y más de dos decimales',()=>{for(const price of [-1,'',1.123])assert.throws(()=>validateProduct({...valid,price}));});
test('rechaza inventario fraccionario',()=>assert.throws(()=>validateProduct({...valid,stock:2.5})));
test('valida identificadores',()=>{assert.equal(parseId('7'),7);assert.throws(()=>parseId('0'));assert.throws(()=>parseId('abc'));});
