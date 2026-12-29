"""Phase 2 rollback of content via REST: puts pages, projects and categories back exactly as backed up before go-live.
Usage: python3 restore2.py DIR [--dry]. Run after re-uploading theme 1.0.19 and Support Desk 1.0.1 (or before, either order works)."""
import sys,json,urllib.request,urllib.error
D=sys.argv[1]; DRY='--dry' in sys.argv; B="https://axdmedia.com/wp-json/"; UA="Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130 Safari/537.36"
def req(m,path,data=None):
    if DRY and m!='GET': print('  [dry]',m,path); return 200,{}
    r=urllib.request.Request(B+path,data=json.dumps(data).encode() if data is not None else None,method=m,headers={"User-Agent":UA,"Content-Type":"application/json","Accept":"application/json"})
    try:
        with urllib.request.urlopen(r,timeout=120) as resp: return resp.status,json.loads(resp.read() or b'{}')
    except urllib.error.HTTPError as e: return e.code,json.loads(e.read() or b'{}')
pages={p['slug']:p for p in json.load(open(D+'/backup/pages.json'))}
for s,p in pages.items():
    c,d=req('POST',f"wp/v2/pages/{p['id']}",{'content':p['content']['raw'],'title':p['title']['raw'],'status':p['status']}); print('restored page',s,c)
c,now=req('GET','wp/v2/pages?per_page=100&status=publish,draft&_fields=id,slug')
for p in now:
    if p['id'] not in {x['id'] for x in pages.values()}: c,d=req('DELETE',f"wp/v2/pages/{p['id']}"); print('trashed new page',p['slug'],c)
for f,tax in [('terms-type.json','axd_project_type'),('terms-industry.json','axd_industry')]:
    for t in json.load(open(D+'/backup/'+f)):
        c,d=req('POST',f"wp/v2/{tax}/{t['id']}",{'name':t['name'],'slug':t['slug']})
        if c==404: c,d=req('POST',f"wp/v2/{tax}",{'name':t['name'],'slug':t['slug']}); print('re-created term',t['slug'],c); t['new_id']=d.get('id')
        else: print('restored term',t['slug'],c)
        if t.get('new_id'): open(D+'/term-map.json','a').write(json.dumps({t['id']:t['new_id']})+'\n')
tmap={}
try:
    for l in open(D+'/term-map.json'): tmap.update({int(k):v for k,v in json.loads(l).items()})
except FileNotFoundError: pass
for p in json.load(open(D+'/backup/projects.json')):
    c,d=req('POST',f"wp/v2/axd_project/{p['id']}",{'content':p['content']['raw'],'status':p['status'],'axd_project_type':[tmap.get(x,x) for x in p['axd_project_type']],'axd_industry':p['axd_industry']}); print('restored project',p['slug'][:40],c)
