"""GA4 go-live via REST. Usage: python3 go3.py DIR G-XXXXXXX [--dry]. Needs theme 1.0.21 active.
Backs up the privacy page and settings first, sets the Measurement ID, updates the privacy policy."""
import sys,json,re,datetime,urllib.request,urllib.error
D=sys.argv[1]; GID=sys.argv[2].strip().upper(); DRY='--dry' in sys.argv; B="https://axdmedia.com/wp-json/"; UA="Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130 Safari/537.36"
if not re.fullmatch(r'G-[A-Z0-9]{4,16}',GID): sys.exit('not a GA4 Measurement ID: '+GID)
def req(m,path,data=None):
    if DRY and m!='GET': print('  [dry]',m,path,data if path.endswith('settings') else list((data or {}).keys())); return 200,{}
    r=urllib.request.Request(B+path,data=json.dumps(data).encode() if data is not None else None,method=m,headers={"User-Agent":UA,"Content-Type":"application/json","Accept":"application/json"})
    try:
        with urllib.request.urlopen(r,timeout=120) as resp: return resp.status,json.loads(resp.read() or b'{}')
    except urllib.error.HTTPError as e: return e.code,json.loads(e.read() or b'{}')
c,t=req('GET','wp/v2/themes?status=active&_fields=version'); print('theme',t[0]['version'])
if not DRY and t[0]['version']!='1.0.21': sys.exit('theme 1.0.21 not active yet - stopping')
c,pg=req('GET','wp/v2/pages?slug=privacy-policy&context=edit'); c,st=req('GET','wp/v2/settings')
json.dump({'privacy':pg,'settings':st},open(D+'/backup/before-ga4.json','w')); print('backed up privacy page + settings')
if 'axd_ga4_id' not in st and not DRY: sys.exit('axd_ga4_id setting not registered - is theme 1.0.21 active?')
c,d=req('POST','wp/v2/settings',{'axd_ga4_id':GID}); print('GA4 ID set',c,d.get('axd_ga4_id'))
new=open(D+'/new/privacy-policy.html').read().replace('{{UPDATED}}',datetime.date.today().strftime('%B %-d, %Y'))
c,d=req('POST',f"wp/v2/pages/{pg[0]['id']}",{'content':new}); print('privacy policy updated',c)
