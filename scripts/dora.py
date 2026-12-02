"""Informe automático: historial CI y despliegues verificados, últimos 30 días."""
import json, os, urllib.request, urllib.parse, datetime as dt, pathlib
repo=os.environ['GITHUB_REPOSITORY']; token=os.environ['GITHUB_TOKEN']
now=dt.datetime.now(dt.timezone.utc); since=now-dt.timedelta(days=30)
branch=os.environ.get('DORA_BRANCH','entrega-2')
def api(path):
    req=urllib.request.Request('https://api.github.com/repos/'+repo+path,headers={'Authorization':'Bearer '+token,'Accept':'application/vnd.github+json','X-GitHub-Api-Version':'2022-11-28'})
    with urllib.request.urlopen(req,timeout=30) as r:return json.load(r)
def parse(s):return dt.datetime.fromisoformat(s.replace('Z','+00:00'))
def avg(values):return round(sum(values)/len(values),2) if values else None
def minutes(a,b):return (parse(b)-parse(a)).total_seconds()/60
def collect():
    runs=[]
    for page in range(1,11):
        batch=api('/actions/workflows/ci-reportes.yml/runs?per_page=100&page='+str(page))['workflow_runs']
        runs += [r for r in batch if r.get('head_branch')==branch and parse(r['created_at'])>=since and r.get('conclusion') in ('success','failure') and r.get('event') in ('push','pull_request','workflow_dispatch')]
        if len(batch)<100 or parse(batch[-1]['created_at'])<since:break
    # Un resultado por SHA: priorizar push, después PR; último intento por tipo.
    by={}
    for r in runs:
        score=(r['event']=='push',parse(r['updated_at']))
        if r['head_sha'] not in by or score>by[r['head_sha']][0]:by[r['head_sha']]=(score,r)
    return sorted([r for _,r in by.values()],key=lambda r:parse(r['updated_at']))
def metrics(runs):
    good=[r for r in runs if r['conclusion']=='success'];bad=[r for r in runs if r['conclusion']=='failure'];leads=[];recover=[];incident=None
    for r in runs:
        if r['conclusion']=='failure':
            if incident is None:incident=r['updated_at']
        else:
            stamp=(r.get('head_commit') or {}).get('timestamp')
            if stamp and minutes(stamp,r['updated_at'])>=0:leads.append(minutes(stamp,r['updated_at']))
            if incident:recover.append(minutes(incident,r['updated_at']));incident=None
    return dict(success=len(good),total=len(runs),failure_rate=round(100*len(bad)/len(runs),2) if runs else None,lead_minutes=avg(leads),mttr_minutes=avg(recover),open_incident=bool(incident))
def production():
    records=json.loads(pathlib.Path('docs/deployments-observed.json').read_text())
    deployed={r['sha']:r for r in records if parse(r['deployed_at'])>=since}
    for page in range(1,11):
        ds=api('/deployments?environment=railway-production&per_page=100&page='+str(page))
        for d in ds:
            if parse(d['created_at'])<since:continue
            states=api('/deployments/'+str(d['id'])+'/statuses?per_page=100')
            ok=[s for s in states if s['state']=='success']
            if not ok:continue
            t=min(s['created_at'] for s in ok)
            if d['sha'] not in deployed and parse(t)>=since:
                c=api('/commits/'+d['sha'])
                deployed[d['sha']]=dict(sha=d['sha'],committed_at=c['commit']['committer']['date'],deployed_at=t,source='GitHub deployment: health y SHA verificados')
        if len(ds)<100 or parse(ds[-1]['created_at'])<since:break
    leads=[minutes(r['committed_at'],r['deployed_at']) for r in deployed.values() if r.get('committed_at') and minutes(r['committed_at'],r['deployed_at'])>=0]
    incidents=json.loads(pathlib.Path('docs/production-incidents.json').read_text())
    affected=[i for i in incidents if i['sha'] in deployed]
    recovery=[minutes(i['observed_at'],i['verified_at']) for i in affected if i.get('verified_at')]
    return dict(deployments=len(deployed),lead_minutes=avg(leads),observed_change_failure_rate=round(100*len(set(i['sha'] for i in affected))/len(deployed),2) if deployed else None,observed_mttr_minutes=avg(recovery),records=list(deployed.values()),incidents=affected)
def fmt(v):return 'N/D' if v is None else str(v)
def main():
    ci=metrics(collect());prod=production()
    result=dict(window_start=since.isoformat(),window_end=now.isoformat(),branch=branch,ci=ci,production=prod)
    report=f"""# Informe técnico DORA — {branch}
Ventana UTC: {since.isoformat()} a {now.isoformat()}.
## Producción (Railway)
- Frecuencia: {prod['deployments']} versiones confirmadas / 30 días.
- Lead Time medio commit a despliegue confirmado: {fmt(prod['lead_minutes'])} min.
- Tasa de cambios con incidente documentado: {fmt(prod['observed_change_failure_rate'])} %.
- MTTR observado: {fmt(prod['observed_mttr_minutes'])} min.
La estabilidad productiva se calcula solo con incidentes registrados; no equivale a monitoreo exhaustivo. El tiempo de verificación puede superar el momento real de recuperación. Las primeras versiones proceden de evidencia de Railway; las siguientes de GitHub Deployments con SHA y salud confirmados.
## Integración continua (indicadores separados)
- Integraciones exitosas: {ci['success']} de {ci['total']} cambios.
- Lead Time commit a CI: {fmt(ci['lead_minutes'])} min.
- Tasa de fallos CI: {fmt(ci['failure_rate'])} %.
- MTTR CI: {fmt(ci['mttr_minutes'])} min. Incidente abierto: {ci['open_incident']}.
Se incluyen push, PR y ejecución manual de la rama; se deduplican SHA. No se confunden fallos de pruebas con caídas de producción. N/D significa ausencia de observaciones válidas.
"""
    pathlib.Path('reports').mkdir(exist_ok=True)
    pathlib.Path('reports/dora.md').write_text(report,encoding='utf-8')
    pathlib.Path('reports/dora.json').write_text(json.dumps(result,indent=2),encoding='utf-8')
    print(report)
if __name__=='__main__':main()
