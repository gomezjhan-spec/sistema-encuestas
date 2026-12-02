import http from 'node:http';
import {readFile} from 'node:fs/promises';
import mysql from 'mysql2/promise';
import {validateProduct,parseId} from './model.mjs';
const db=mysql.createPool({host:process.env.DB_HOST||'db',port:Number(process.env.DB_PORT||3306),user:process.env.DB_USER||'catalogo',password:process.env.DB_PASSWORD,database:process.env.DB_NAME||'catalogo',connectionLimit:5});
for(let attempt=1;;attempt++){
 try{await db.query('CREATE TABLE IF NOT EXISTS products (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, description VARCHAR(500) NOT NULL, price DECIMAL(10,2) NOT NULL, stock INT UNSIGNED NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)');break;}
 catch(e){if(attempt>=30)throw e;console.log('Esperando MySQL: '+String(e.code||'conexión'));await new Promise(resolve=>setTimeout(resolve,2000));}
}
function json(res,status,data){res.writeHead(status,{'Content-Type':'application/json; charset=utf-8','Cache-Control':'no-store'});res.end(JSON.stringify(data));}
async function body(req){
 let bytes=0;const parts=[];
 for await(const part of req){bytes+=part.length;if(bytes>16384)throw new Error('Solicitud demasiado grande.');parts.push(part);}
 try{return JSON.parse(Buffer.concat(parts).toString('utf8'));}catch{throw new Error('JSON inválido.');}
}
const server=http.createServer(async(req,res)=>{
 try{
  const path=new URL(req.url,'http://localhost').pathname;
  if(req.method==='GET'&&path==='/'){const html=await readFile(new URL('./index.html',import.meta.url));res.writeHead(200,{'Content-Type':'text/html; charset=utf-8'});return res.end(html);}
  if(req.method==='GET'&&path==='/health'){await db.query('SELECT 1');return json(res,200,{status:'ok'});}
  if(path==='/api/products'){
   if(req.method==='GET'){const [rows]=await db.query('SELECT * FROM products ORDER BY id DESC');return json(res,200,rows);}
   if(req.method==='POST'){const p=validateProduct(await body(req));const [r]=await db.execute('INSERT INTO products(name,description,price,stock) VALUES(?,?,?,?)',[p.name,p.description,p.price,p.stock]);return json(res,201,{id:r.insertId,...p});}
  }
  const match=path.match(/^\/api\/products\/(\d+)$/);
  if(match){const id=parseId(match[1]);
   if(req.method==='PUT'){const p=validateProduct(await body(req));const [r]=await db.execute('UPDATE products SET name=?,description=?,price=?,stock=? WHERE id=?',[p.name,p.description,p.price,p.stock,id]);return json(res,r.affectedRows?200:404,r.affectedRows?{id,...p}:{error:'No encontrado'});}
   if(req.method==='DELETE'){const [r]=await db.execute('DELETE FROM products WHERE id=?',[id]);return json(res,r.affectedRows?200:404,r.affectedRows?{deleted:true}:{error:'No encontrado'});}
  }
  return json(res,404,{error:'No encontrado'});
 }catch(e){if(e.code){console.error(e.code);return json(res,503,{error:'Base de datos no disponible'});}return json(res,400,{error:e.message});}
});
server.listen(Number(process.env.PORT||3000),'0.0.0.0',()=>console.log('Catálogo listo'));
