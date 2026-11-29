import urllib.request,urllib.error,http.cookiejar,re
base='http://localhost:8080/'
for role in ('admin','ventanilla','encuestador','calidad','enrutador'):
    browser=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
    html=browser.open(base+'login.php').read().decode();token=re.search(r'name="csrf_token" value="([^"]+)"',html).group(1)
    from urllib.parse import urlencode
    r=browser.open(base+'login.php',urlencode(dict(login=role,password='CiDemoPassword123',csrf_token=token)).encode());assert 'dashboard.php' in r.url,role
    assert 'Panel de control' in r.read().decode(),role
    if role=='admin': assert browser.open(base+'reporte.php?pdf=1').read().startswith(b'%PDF-1.4')
    elif role=='encuestador':
        assert 'Hoja de ruta' in browser.open(base+'rutas.php').read().decode() or 'Hojas de ruta' in browser.open(base+'rutas.php').read().decode()
        try:browser.open(base+'solicitudes.php');raise AssertionError('Encuestador accedió a datos globales')
        except urllib.error.HTTPError as e:assert e.code==403
    print('PASS HTTP '+role)
