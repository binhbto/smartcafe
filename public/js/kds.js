const KDS_API = window.BARISTA_API_BASE;
const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
let refreshing = false, busy = false, lastIds = new Set(), loadedOnce = false;
const safe = s => String(s ?? '').replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
async function requestKds(path, method='GET', data=null) {
  const r = await fetch(KDS_API + path, {method, credentials:'same-origin', headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':csrf}, body:data?JSON.stringify(data):undefined});
  const payload = await r.json().catch(()=>({message:'Máy chủ không trả về JSON'}));
  if (!r.ok) throw new Error(payload.message || `HTTP ${r.status}`);
  return payload;
}
async function refreshKds() {
  if (refreshing || busy || document.hidden) return;
  refreshing=true;
  try {
    const result=await requestKds('/board');
    const newIds=new Set(result.orders.map(o=>String(o.id)));
    if (loadedOnce && [...newIds].some(id=>!lastIds.has(id))) playNewOrderChime();
    loadedOnce=true; lastIds=newIds;
    kdsOrders=result.orders.map(o=>({ ...o, id:safe(o.id), channel:safe(o.channel), items:o.items.map(i=>({...i, name:safe(i.name), size:safe(i.size), sugar:safe(i.sugar), ice:safe(i.ice), toppings:i.toppings.map(safe), note:safe(i.note)})) }));
    stockItems=result.stock.map(s=>({...s, name:safe(s.name), group:safe(s.group)}));
    kdsState.completedPrepTimes=result.prepTimes;
    renderAllKdsViews(); updateOutOfStockBadge();
  } catch(e) { console.error('KDS:',e); if(!loadedOnce)showToast('Không tải được dữ liệu KDS: '+e.message,'error'); }
  finally {refreshing=false;}
}
async function mutateKds(path,data={}) {
  if(busy)return;
  busy=true;
  try { await requestKds(path,'POST',data); busy=false; await refreshKds(); }
  catch(e){busy=false;showToast(e.message,'error');}
}
function acceptNextFifoBatch(){mutateKds('/accept-batch');}
function acceptSingleOrder(orderId){mutateKds('/orders/'+encodeURIComponent(orderId)+'/accept');}
function completeEntireOrder(orderId){mutateKds('/orders/'+encodeURIComponent(orderId)+'/complete');}
function notifyCashierOrderReady(orderId){mutateKds('/orders/'+encodeURIComponent(orderId)+'/notify');}
function archiveServedOrder(orderId){mutateKds('/orders/'+encodeURIComponent(orderId)+'/served');}
function simulateIncomingOrder(){refreshKds();}
function toggleStockItem(id){mutateKds('/stock/'+encodeURIComponent(id)+'/toggle');}
// Original UI timer is kept; authoritative elapsed seconds are resynchronized from DB.
document.addEventListener('DOMContentLoaded',()=>{refreshKds();setInterval(refreshKds,5000);});
