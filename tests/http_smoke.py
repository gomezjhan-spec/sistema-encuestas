import urllib.request,urllib.error,http.cookiejar,re,json,os
from urllib.parse import urlencode
base=os.environ.get('TEST_BASE_URL','http://localhost:8080/').rstrip('/')+'/'
password=os.environ.get('TEST_PASSWORD','CiDemoPassword123')
def check_page(browser,path,needle):
    html=browser.open(base+path).read().decode()
    assert needle in html, path
    return html
def forbidden(browser,path):
    try:browser.open(base+path);raise AssertionError('Acceso indebido: '+path)
    except urllib.error.HTTPError as e:assert e.code==403,(path,e.code)
def login(role):
    b=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
    html=check_page(b,'login.php','csrf_token')
    token=re.search(r'name="csrf_token" value="([^"]+)"',html).group(1)
    r=b.open(base+'login.php',urlencode(dict(login=role,password=password,csrf_token=token)).encode())
    assert 'dashboard.php' in r.url,role
    assert 'Panel de control' in r.read().decode(),role
    return b
assert json.load(urllib.request.urlopen(base+'health.php'))['status']=='ok'
print('PASS HTTP health')
for role in ('admin','ventanilla','encuestador','calidad','enrutador'):
    b=login(role)
    check_page(b,'cuenta.php','Cambiar contraseña')
    check_page(b,'puntos.php','Puntos de atención')
    if role=='admin':
        assert b.open(base+'reporte.php?pdf=1').read().startswith(b'%PDF-1.4')
        check_page(b,'usuarios.php','Usuarios y perfiles')
    else: forbidden(b,'usuarios.php');forbidden(b,'reporte.php')
    if role in ('admin','ventanilla'):
        check_page(b,'nueva_solicitud.php','Comuna 22')
    else:forbidden(b,'nueva_solicitud.php')
    if role=='encuestador':
        check_page(b,'rutas.php','Hojas de ruta');forbidden(b,'solicitudes.php');forbidden(b,'bitacora.php')
    elif role=='calidad':
        check_page(b,'solicitudes.php?estado=en_revision','Revisión');forbidden(b,'rutas.php')
    elif role=='enrutador':
        check_page(b,'bitacora.php','Bitácora');check_page(b,'rutas.php','Generar carga')
    print('PASS HTTP '+role)
