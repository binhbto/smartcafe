"""Static data checks for the single-store SQL (does not replace MySQL import)."""
import re, sys, collections
from pathlib import Path
sql=Path(sys.argv[1]).read_text()
q=r"'(?:\\.|''|[^'\\])*'"
tables={m[1]:set(re.findall(r'^  `([^`]+)`',m[2],re.M)) for m in re.finditer(r'CREATE TABLE `([^`]+)` \((.*?)\n\)',sql,re.S)}
rows=collections.defaultdict(list)
for m in re.finditer(r'INSERT INTO `([^`]+)` \((.*?)\) VALUES\s*((?:'+q+r"|[^';])*);",sql,re.S):
 t=m[1];cols=re.findall(r'`([^`]+)`',m[2]);assert set(cols)<=tables[t]
 for raw in re.findall(r"\((?:"+q+r"|[^()'])*\)",m[3]):
  vals=[x.strip() for x in re.findall(q+r"|[^,'\s][^,']*",raw[1:-1])]
  assert len(vals)==len(cols),(t,len(vals),len(cols))
  rows[t].append(dict(zip(cols,vals)))
assert all('branch_id' not in cols for cols in tables.values())
assert {r['name'] for r in rows['roles']}=={"'admin'","'cashier'","'barista'"}
role={r['id']:r['name'] for r in rows['roles']}
users={r['id']:r for r in rows['users']}
active_admins={r['user_id'] for r in rows['user_roles'] if role[r['role_id']]=="'admin'" and users[r['user_id']]['status']=="'active'"}
assert len(active_admins)==1, active_admins
print('Active admin count:',len(active_admins))
fail=[]; fk=0; uniques=0
for m in re.finditer(r'ALTER TABLE `([^`]+)`\s+(.*?);',sql,re.S):
 t=m[1]
 for u in re.finditer(r'ADD (?:PRIMARY KEY|UNIQUE KEY `[^`]+`) \((.*?)\)',m[2]):
  cs=re.findall(r'`([^`]+)`',u[1]);seen=set();uniques+=1
  for r in rows[t]:
   k=tuple(r[c] for c in cs)
   if 'NULL' in k:continue
   if k in seen:fail.append(('duplicate',t,cs,k))
   seen.add(k)
 for f in re.finditer(r'FOREIGN KEY \((.*?)\) REFERENCES `([^`]+)` \((.*?)\)',m[2]):
  a=re.findall(r'`([^`]+)`',f[1]); b=re.findall(r'`([^`]+)`',f[3]);target=f[2];fk+=1
  keys={tuple(r[c] for c in b) for r in rows[target]}
  for r in rows[t]:
   k=tuple(r[c] for c in a)
   if 'NULL' not in k and k not in keys:fail.append(('orphan',t,a,k,target))
print('Tables:',len(tables),'records:',sum(map(len,rows.values())),'foreign keys:',fk,'unique keys:',uniques)
print('Failures:',len(fail))
for error in fail[:25]:print(error)
if fail:sys.exit(1)
