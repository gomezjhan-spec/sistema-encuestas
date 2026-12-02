"""Indicadores del entorno de entrega Docker del catálogo, no del servicio web PHP."""
import os,json,datetime as dt,urllib.request,pathlib
repo=os.environ['GITHUB_REPOSITORY'];token=os.environ['GITHUB_TOKEN'];now=dt.datetime.now(dt.timezone.utc);since=now-dt.timedelta(days=30)
def parse(s):return dt.datetime.fromisoformat(s.replace('Z','+00:00'))
def api(path):
    req=urllib.request.Request('https://api.github.com/repos/'+repo+path,headers={'Authorization':'Bearer '+token,'Accept':'application/vnd.github+json'})
    with urllib.request.urlopen(req,timeout=30) as r:return json.load(r)
runs=[]
for page in range(1,11):
    batch=api('/actions/workflows/taller-catalogo.yml/runs?per_page=100&page='+str(page))['workflow_runs']
    runs.extend(r for r in batch if r.get('head_branch')=='entrega-2' and r.get('conclusion') in ('success','failure') and parse(r['created_at'])>=since)
    if len(batch)<100 or parse(batch[-1]['created_at'])<since:break
# La prueba CRUD es la puerta de entrega; incluir el resultado de esta ejecución
# aunque GitHub todavía no haya finalizado el workflow.
outcome=os.environ.get('DELIVERY_OUTCOME')
sha=os.environ.get('DELIVERY_SHA')
if outcome in ('success','failure') and sha:
    commit=api('/commits/'+sha)
    stamp=commit['commit']['committer']['date']
    runs.append(dict(head_sha=sha,conclusion=outcome,updated_at=now.isoformat(),head_commit={'timestamp':stamp}))
by={}
for r in sorted(runs,key=lambda x:x['updated_at']):by[r['head_sha']]=r
runs=sorted(by.values(),key=lambda x:x['updated_at'])
success=[];leads=[];recover=[];incident=None;failed=0
for r in runs:
    if r['conclusion']=='failure':
        failed+=1
        if incident is None:incident=parse(r['updated_at'])
    else:
        success.append(r['head_sha'])
        stamp=(r.get('head_commit') or {}).get('timestamp')
        if stamp and parse(stamp)<=parse(r['updated_at']):leads.append((parse(r['updated_at'])-parse(stamp)).total_seconds()/60)
        if incident is not None:recover.append((parse(r['updated_at'])-incident).total_seconds()/60);incident=None
def avg(x):return round(sum(x)/len(x),2) if x else None
result=dict(window_start=since.isoformat(),window_end=now.isoformat(),scope='entorno efímero Docker del catálogo en CI',deployment_frequency=len(success),lead_minutes=avg(leads),change_failure_rate=round(100*failed/len(runs),2) if runs else None,mttr_minutes=avg(recover),open_incident=incident is not None,observations=len(runs))
p=pathlib.Path('reports');p.mkdir(exist_ok=True);(p/'dora-catalogo.json').write_text(json.dumps(result,indent=2))
report='# DORA — catálogo (entorno de entrega Docker, no producción pública)\n\n'+ '\n'.join('- '+k+': '+('N/D' if v is None else str(v)) for k,v in result.items())+'\n\nUn despliegue exitoso significa construir, arrancar y probar CRUD en CI. Para el historial se usa el fin del workflow; la corrida actual se incorpora con el resultado de la puerta CRUD y la hora de generación. Se deduplican revisiones por SHA. Un fallo es del entorno de entrega, no una caída de producción.\n'
(p/'dora-catalogo.md').write_text(report);print(report)
