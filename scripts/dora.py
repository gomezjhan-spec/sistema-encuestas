"""Métricas de integración según Clase 10f; NO equivalen a producción."""
import json, os, urllib.request, urllib.parse, datetime as dt
repo=os.environ['GITHUB_REPOSITORY']; token=os.environ['GITHUB_TOKEN']; now=dt.datetime.now(dt.timezone.utc); since=now-dt.timedelta(days=30)
def api(path):
    req=urllib.request.Request('https://api.github.com/repos/'+repo+path,headers={'Authorization':'Bearer '+token,'Accept':'application/vnd.github+json','X-GitHub-Api-Version':'2022-11-28'})
    with urllib.request.urlopen(req) as r:return json.load(r)
def parse(s):return dt.datetime.fromisoformat(s.replace('Z','+00:00'))
branch=os.environ.get('DORA_BRANCH') or os.environ.get('GITHUB_REF_NAME','main')
if os.environ.get('GITHUB_EVENT_NAME')=='pull_request': branch=os.environ.get('GITHUB_BASE_REF','main')
runs=[]
for page in range(1,11):
    batch=api('/actions/workflows/ci-reportes.yml/runs?branch='+urllib.parse.quote(branch,safe='')+'&event=push&status=completed&per_page=100&page='+str(page))['workflow_runs']
    runs += [r for r in batch if parse(r['created_at'])>=since and r['conclusion'] in ('success','failure')]
    if len(batch)<100 or parse(batch[-1]['created_at'])<since:break
runs.sort(key=lambda r:r['created_at']);good=[r for r in runs if r['conclusion']=='success'];bad=[r for r in runs if r['conclusion']=='failure'];leads=[];recovery=[];incident=None
for r in runs:
    if r['conclusion']=='failure':
        if incident is None:incident=parse(r['updated_at'])
    else:
        stamp=(r.get('head_commit') or {}).get('timestamp')
        if stamp:leads.append(max(0,(parse(r['updated_at'])-parse(stamp)).total_seconds()/60))
        if incident is not None:recovery.append(max(0,(parse(r['updated_at'])-incident).total_seconds()/60));incident=None
def avg(x):return round(sum(x)/len(x),2) if x else 'N/D'
report=f'''# Reporte DORA — integración (proxy, no producción)\n\nVentana UTC: {since.date()} a {now.date()}. Solo ejecuciones push en {branch}, finalizadas (success/failure).\n\n- Integraciones exitosas: {len(good)} / 30 días. Frecuencia de despliegue productivo: N/D sin registro de producción.\n- Lead time medio commit → fin de CI: {avg(leads)} min.\n- Fallos de integración: {round(100*len(bad)/len(runs),2) if runs else 'N/D'} % ({len(bad)}/{len(runs)}).\n- MTTR de CI: {avg(recovery)} min, desde fallo detectado hasta siguiente ejecución exitosa; incidentes abiertos: {int(incident is not None)}.\n\nEstos indicadores son aproximaciones del pipeline. No prueban despliegue ni recuperación de producción. La ejecución actual no se incluye hasta finalizar.\n'''
os.makedirs('reports',exist_ok=True);open('reports/dora.md','w').write(report);print(report)
