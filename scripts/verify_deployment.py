"""Registra una entrega solo si producción responde con el SHA esperado."""
import json, os, time, urllib.request
repo=os.environ['GITHUB_REPOSITORY']; sha=os.environ.get('EXPECTED_SHA') or os.environ['GITHUB_SHA']; token=os.environ['GITHUB_TOKEN']
url='https://encuesta-web-production.up.railway.app'
def post(path,body):
    req=urllib.request.Request('https://api.github.com/repos/'+repo+path,data=json.dumps(body).encode(),headers={'Authorization':'Bearer '+token,'Accept':'application/vnd.github+json','Content-Type':'application/json','X-GitHub-Api-Version':'2022-11-28'},method='POST')
    with urllib.request.urlopen(req,timeout=30) as r:return json.load(r)
for attempt in range(18):
    try:
        with urllib.request.urlopen(url+'/health/',timeout=10) as r: data=json.load(r)
        if data.get('status')=='ok' and data.get('revision')==sha:break
    except Exception:pass
    time.sleep(10)
else:raise SystemExit('No se confirmó el SHA esperado en producción; no se registra éxito.')
d=post('/deployments',dict(ref=sha,environment='railway-production',auto_merge=False,required_contexts=[],production_environment=True,description='Railway: SHA y base de datos comprobados'))
post('/deployments/'+str(d['id'])+'/statuses',dict(state='success',environment='railway-production',environment_url=url,description='Healthcheck y revisión exacta confirmados',auto_inactive=True))
print('Despliegue verificado: '+sha)
