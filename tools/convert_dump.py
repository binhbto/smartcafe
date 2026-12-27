"""Convert the original SmartCafe MySQL dump offline; do not use on arbitrary SQL."""
import re, sys, collections, decimal
from pathlib import Path
D=decimal.Decimal
source=Path(sys.argv[1]); dest=Path(sys.argv[2])
s=source.read_text(encoding='utf-8-sig')
quoted=r"'(?:\\.|''|[^'\\])*'"
# SQL statement boundaries, ignoring quoted literals.
pattern=re.compile(r"(?m)^(CREATE TABLE|INSERT INTO|ALTER TABLE) `([^ `]+)`(?:"+quoted+r"|[^';])*;",re.S)
statements=list(pattern.finditer(s))
assert len(statements)>100,len(statements)
rows={}; columns={}
for m in statements:
 if m[1]!='INSERT INTO':continue
 t=m[2]; h,body=m[0].split(' VALUES',1)
 cols=re.findall(r'`([^\x60]+)`',h)[1:]
 if t in columns:assert columns[t]==cols
 columns[t]=cols
 rr=re.findall(r"\((?:"+quoted+r"|[^()'])*\)",body)
 for r in rr:
  vals=re.findall(quoted+r"|[^,'\s][^,']*",r[1:-1]) # tokens include no commas except quoted values
  vals=[x.strip() for x in vals]
  assert len(vals)==len(cols),(t,len(vals),len(cols))
  rows.setdefault(t,[]).append(vals)
before={t:len(r) for t,r in rows.items()}
def idx(t,k):return columns[t].index(k)
def group(t,k):
 result=collections.defaultdict(list)
 for r in rows.get(t,[]):result[r[idx(t,k)]].append(r)
 return result
roles={r[idx('roles','name')]:r[0] for r in rows['roles']}
a,b=roles["'admin'"],roles["'super_admin'"]
old_admin_ids={r[idx('user_roles','user_id')] for r in rows['user_roles'] if r[idx('user_roles','role_id')]==b}
all_admin_ids={r[idx('user_roles','user_id')] for r in rows['user_roles'] if r[idx('user_roles','role_id')] in (a,b)}
active_ids={r[0] for r in rows['users'] if r[idx('users','status')]=="'active'"}
candidates=(old_admin_ids & active_ids) or (all_admin_ids & active_ids)
assert candidates, 'No active administrator. Resolve explicitly before conversion.'
owner=min(candidates,key=int)
for r in rows['users']:
 if r[0] in all_admin_ids and r[0] != owner:
  r[idx('users','status')]="'inactive'"
 if r[0] in all_admin_ids:
  r[idx('users','remember_token')]='NULL'
rows['roles']=[r for r in rows['roles'] if r[0]!=b]
for r in rows['roles']:
 if r[0]==a:r[idx('roles','description')]="'Quản trị quán'"
seen=set(); new=[]
for r in rows['user_roles']:
 if r[idx('user_roles','role_id')]==b:r[idx('user_roles','role_id')]=a
 k=tuple(r[1:3])
 if k not in seen:new.append(r);seen.add(k)
rows['user_roles']=new
for r in rows.get('role_hourly_rates',[]):
 if r[idx('role_hourly_rates','role_id')]==b:r[idx('role_hourly_rates','role_id')]=a
# Preserve highest precedence when legacy accounts have multiple roles.
# Keep existing assignments; admin is prioritized at login.
t='branch_inventory'; merged=[]
for k,g in group(t,'ingredient_id').items():
 r=min(g,key=lambda x:int(x[0])).copy()
 for col in ['stock_quantity','min_stock']:
  i=idx(t,col); r[i]=str(sum(D(x[i].strip("'")) for x in g))
 r[idx(t,'updated_at')]=max(x[idx(t,'updated_at')] for x in g)
 merged.append(r)
rows[t]=merged
t='branch_products'; availability=group(t,'product_id')
for r in rows['products']:
 g=availability.get(r[0],[])
 active=all(x[idx(t,'is_active')]=='1' for x in g)
 reasons=[x[idx(t,'stop_reason')] for x in g if x[idx(t,'stop_reason')]!='NULL']
 r.extend(['1' if active else '0',reasons[0] if reasons else 'NULL'])
columns['products']+=['is_available','stop_reason']
# Identical periods combine target amounts; preserve every original target row instead,
# because user-entered notes and statuses may be different.
drop={'branches','user_branches','branch_products','admin_login_challenges'}
rename={'branch_inventory':'inventory','branch_revenue_targets':'revenue_targets'}
for t in list(columns):
 if 'branch_id' in columns[t] and t not in drop:
  i=idx(t,'branch_id');columns[t].pop(i)
  for r in rows[t]:r.pop(i)
# Emit structural statements preserving original indexes and foreign keys except removed fields.
out=['-- SmartCafe single-store data; converted from the supplied repository dump.','SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";','SET time_zone = "+00:00";','SET NAMES utf8mb4;']
inserted=set()
for m in statements:
 kind,t=m[1],m[2]; raw=m[0]
 if t in drop:continue
 if kind=='INSERT INTO':
  if t in inserted:continue
  inserted.add(t); rr=rows[t]
  for i in range(0,len(rr),200):
   chunk=rr[i:i+200]
   if chunk:out.append('INSERT INTO `'+rename.get(t,t)+'` ('+', '.join('`'+c+'`' for c in columns[t])+') VALUES\n'+',\n'.join('('+', '.join(r)+')' for r in chunk)+';')
  continue
 lines=raw.splitlines()
 head=lines[0]; tail=[]
 for line in lines[1:]:
  if '`branch_id`' in line:
   if 'ADD UNIQUE KEY `uq_branch_ingredient`' in line:line='  ADD UNIQUE KEY `uq_inventory_ingredient` (`ingredient_id`),'
   elif 'ADD UNIQUE KEY `uq_payroll_period`' in line:line='  ADD KEY `idx_payroll_period` (`period_start`,`period_end`),'
   elif 'ADD UNIQUE KEY `uq_pref`' in line:line='  ADD KEY `idx_pref` (`user_id`,`shift_id`,`work_date`),'
   elif 'ADD KEY' in line and '(`branch_id`,' in line:
    line=line.replace('_branch_','_').replace('`branch_id`,','')
   else:continue
  tail.append(line)
 if kind=='CREATE TABLE':
  if t=='products':
   tail[-2]=tail[-2].rstrip(',')+','
   tail[-1:-1]=["  `is_available` tinyint(1) NOT NULL DEFAULT 1,","  `stop_reason` varchar(255) DEFAULT NULL"]
  # remove trailing comma before close
  tail[-2]=tail[-2].rstrip(',')
  if t=='users':tail=[x.replace('varchar(50)','varchar(255)') if '`pin_code`' in x else x for x in tail]
  if t=='branch_inventory':tail=[x.replace('decimal(12,3)','decimal(18,3)') for x in tail]
  if tail[-1].strip()==') ;':tail[-1]=') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;'
 else:
  if not tail:continue
  tail[-1]=tail[-1].rstrip(',;')+';'
 raw='\n'.join([head]+tail)
 for old,new in rename.items():raw=raw.replace(old,new)
 raw=raw.replace('utf8mb4_0900_ai_ci','utf8mb4_unicode_ci')
 out.append(raw)
result='\n\n'.join(out)+'\n'
assert not re.search(r'`branch_id`|`branches`|`branch_products`|`user_branches`|super_admin|admin_login_challenges',result)
dest.write_text(result)
print('Before -> after (kept tables):')
for t,n in before.items():print(t,n,'->',0 if t in drop else len(rows[t]))
print('Inventory totals:',sum(D(r[idx('branch_inventory','stock_quantity')].strip("'")) for r in rows['branch_inventory']))
