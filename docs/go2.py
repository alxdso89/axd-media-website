"""Phase 2 go-live via REST. Usage: python3 go2.py DIR [--dry]. Stops unless theme 1.0.20 and Support Desk 1.0.2 are active."""
import sys,json,re,urllib.request,urllib.error
D=sys.argv[1]; DRY='--dry' in sys.argv; B="https://axdmedia.com/wp-json/"; UA="Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130 Safari/537.36"
def req(m,path,data=None):
    if DRY and m!='GET': print('  [dry]',m,path,list((data or {}).keys())); return 200,{}
    r=urllib.request.Request(B+path,data=json.dumps(data).encode() if data is not None else None,method=m,headers={"User-Agent":UA,"Content-Type":"application/json","Accept":"application/json"})
    try:
        with urllib.request.urlopen(r,timeout=120) as resp: return resp.status,json.loads(resp.read() or b'{}')
    except urllib.error.HTTPError as e: return e.code,json.loads(e.read() or b'{}')
c,t=req('GET','wp/v2/themes?status=active&_fields=version'); c,pl=req('GET','wp/v2/plugins?_fields=plugin,version,status')
sd=[p for p in pl if p['plugin'].startswith('axd-support-desk')][0]; print('theme',t[0]['version'],'| support desk',sd['version'],sd['status'])
if not DRY and (t[0]['version']!='1.0.20' or sd['version']!='1.0.2' or sd['status']!='active'): sys.exit('new theme/plugin not active yet - stopping')
pages={p['slug']:p for p in json.load(open(D+'/backup/pages.json'))}
new=lambda s: open(f'{D}/new/{s}.html').read()
# 1. updated pages (content only; titles unchanged)
for s in ['home','about-us','our-work','nonprofits','healthcare','legal','data-analytics-dashboards','custom-applications-ai','website-development','it-support-consulting','ai-consulting-strategy']:
    c,d=req('POST',f"wp/v2/pages/{pages[s]['id']}",{'content':new(s)}); print('updated',s,c)
# 2. new pages (skip if they already exist)
for slug,title,parent,order,src in [('business-professional-services','Business & Professional Services',0,9,'business-professional-services'),('leadership','Leadership',0,12,'leadership'),
                                    ('thank-you','Thank You',pages['contact']['id'],0,'thank-you'),('case-submitted','Case Submitted',pages['support']['id'],0,'case-submitted')]:
    c,ex=req('GET',f'wp/v2/pages?slug={slug}&parent={parent}&status=publish,draft&_fields=id')
    data={'title':title,'slug':slug,'parent':parent,'menu_order':order,'status':'publish','content':new(src)}
    if ex: c,d=req('POST',f"wp/v2/pages/{ex[0]['id']}",data); print('page exists, updated',slug,c)
    else: c,d=req('POST','wp/v2/pages',data); print('created',slug,c,d.get('link'))
# 3. categories
for tax,tid,name,slug in [('axd_project_type',4,'Websites & Digital','websites'),('axd_project_type',2,'Dashboards & Analytics','dashboards-reporting'),('axd_project_type',12,'E-commerce & Booking','ecommerce'),
                          ('axd_project_type',5,'Automation & Integration','automation-integration'),('axd_industry',9,'Business & Professional Services','business')]:
    c,d=req('POST',f'wp/v2/{tax}/{tid}',{'name':name,'slug':slug}); print('term',slug,c)
# 4. project categories (merge Workflow Automation 13 into 5; add delivered categories)
projects={p['id']:p for p in json.load(open(D+'/backup/projects.json'))}
add={132:[12],118:[12],120:[2],105:[5]}
for pid,p in projects.items():
    types=list(p['axd_project_type']); orig=list(types)
    if 13 in types: types=[x for x in types if x!=13]+([5] if 5 not in types else [])
    for x in add.get(pid,[]):
        if x not in types: types.append(x)
    if types!=orig: c,d=req('POST',f'wp/v2/axd_project/{pid}',{'axd_project_type':types}); print('project types',p['slug'][:40],orig,'->',types,c)
c,d=req('DELETE','wp/v2/axd_project_type/13?force=true'); print('deleted Workflow Automation term',c)
# 5. confidential client label
lab='<!-- wp:group {"layout":{"type":"default"}} -->\n<div class="wp-block-group"><!-- wp:paragraph {"className":"axd-cs__label"} -->\n<p class="axd-cs__label">Client</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Confidential healthcare organization</p>\n<!-- /wp:paragraph --></div>\n<!-- /wp:group -->\n\n'
for pid in (30,32):
    raw=projects[pid]['content']['raw']
    if 'Confidential healthcare organization' in raw: continue
    new_raw,n=re.subn(r'(<div class="wp-block-group axd-cs">)',r'\1'+lab.replace('\\','\\\\'),raw,count=1)
    if n!=1: print('!! could not place client label on',pid); continue
    c,d=req('POST',f'wp/v2/axd_project/{pid}',{'content':new_raw}); print('client label',projects[pid]['slug'],c)
# 6. merge Grant & Program Reporting (unpublish; theme redirects the old URL)
c,d=req('POST','wp/v2/axd_project/34',{'status':'draft'}); print('grant project -> draft',c)
