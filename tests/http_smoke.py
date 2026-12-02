import urllib.request,urllib.error,http.cookiejar,re,json,os
from urllib.parse import urlencode
from html.parser import HTMLParser
class Options(HTMLParser):
    def __init__(self, name):
        super().__init__(); self.name=name; self.active=False; self.options={}; self.option=None
    def handle_starttag(self, tag, attrs):
        a=dict(attrs)
        if tag=='select': self.active=a.get('name')==self.name
        if tag=='option' and self.active: self.option=a.get('value',''); self.options[self.option]=''
    def handle_data(self, data):
        if self.active and self.option is not None:self.options[self.option]+=data
    def handle_endtag(self, tag):
        if tag=='option':self.option=None
        if tag=='select':self.active=False;self.option=None
def choices(html,name):
    p=Options(name);p.feed(html);return {k:v.strip() for k,v in p.options.items() if k}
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
    points_html=check_page(b,'puntos.php','Puntos de atención')
    assert '8 / 8' in points_html, 'Faltan puntos georreferenciados'
    if role=='admin':
        assert b.open(base+'reporte.php?pdf=1').read().startswith(b'%PDF-1.4')
        html=check_page(b,'usuarios.php','Usuarios y perfiles')
        options=choices(html,'id_rol')
        assert set(options.values())=={'Administrador','Ventanilla','Encuestador','Calidad','Enrutador'},options
        token=re.search(r'name="csrf_token" value="([^"]+)"',html).group(1)
        roleid=next(k for k,v in options.items() if v=='Calidad')
        payload=dict(csrf_token=token,nombres='Prueba',apellidos='CI',usuario='prueba_ci_usuario',correo='prueba_ci@example.invalid',password='CiCuentaNueva2026!',id_rol=roleid)
        created=b.open(base+'usuarios.php',urlencode(payload).encode()).read().decode()
        assert 'Usuario creado correctamente.' in created and 'prueba_ci_usuario' in created
        print('PASS HTTP cinco opciones de perfil y creación de cuenta')
        invalid=dict(payload,id_rol='99999',usuario='prueba_ci_invalida',correo='invalida@example.invalid')
        html=b.open(base+'usuarios.php',urlencode(invalid).encode()).read().decode()
        assert 'Selecciona uno de los perfiles disponibles.' in html
        print('PASS HTTP rechazo de perfil inexistente')
    else: forbidden(b,'usuarios.php');forbidden(b,'reporte.php')
    if role in ('admin','ventanilla'):
        html=check_page(b,'nueva_solicitud.php','Comuna 22')
        assert len(choices(html,'id_punto'))==8
        assert len(choices(html,'comuna'))==23
        assert len(choices(html,'corregimiento'))==15
    else:forbidden(b,'nueva_solicitud.php')
    if role=='encuestador':
        check_page(b,'rutas.php','Hojas de ruta');forbidden(b,'solicitudes.php');forbidden(b,'bitacora.php')
    elif role=='calidad':
        check_page(b,'solicitudes.php?estado=en_revision','Revisión');forbidden(b,'rutas.php')
    elif role=='enrutador':
        check_page(b,'bitacora.php','Bitácora');html=check_page(b,'rutas.php','Generar carga');assert len(choices(html,'point'))==8;assert len(choices(html,'surveyor'))>=1
    print('PASS HTTP '+role)
