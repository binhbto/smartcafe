(() => {
'use strict';
const api = window.CASHIER_API_BASE;
const csrf = document.querySelector('meta[name="csrf-token"]').content;
const state = { products:[], categories:[], optionGroups:[], optionValues:[], tables:[], tableId:null, orders:[], orderId:null, cart:[], category:'all', view:'menu', busy:false, checkoutKey:null };
const $ = id => document.getElementById(id);
const money = n => new Intl.NumberFormat('vi-VN').format(Number(n || 0)) + 'đ';
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
function toast(msg) { const e=$('toast');e.textContent=msg;e.classList.remove('hidden');clearTimeout(toast.timer);toast.timer=setTimeout(()=>e.classList.add('hidden'),4500); }
async function request(path,opts={}) { const r=await fetch(api+path,{credentials:'same-origin',...opts,headers:{Accept:'application/json','Content-Type':'application/json','X-CSRF-TOKEN':csrf,...opts.headers}}); const data=await r.json().catch(()=>({})); if(!r.ok)throw Error(data.message || Object.values(data.errors||{})[0]?.[0] || `Lỗi HTTP ${r.status}`);return data; }
function icons(){window.lucide?.createIcons();}
function view(tab){state.view=tab;$('menu-panel').classList.toggle('hidden',tab!=='menu');$('tables-panel').classList.toggle('hidden',tab!=='tables');$('tables-panel').classList.toggle('flex',tab==='tables');$('tab-menu').className=tab==='menu'?'bg-caramel text-espresso px-3 py-2 rounded-lg':'bg-roast px-3 py-2 rounded-lg';$('tab-tables').className=tab==='tables'?'bg-caramel text-espresso px-3 py-2 rounded-lg':'bg-roast px-3 py-2 rounded-lg';}
function renderCategories(){ $('categories').innerHTML=[{id:'all',name:'Tất cả'},...state.categories].map(c=>`<button data-category="${c.id}" class="shrink-0 rounded-full px-3 py-1.5 text-xs font-bold border ${String(state.category)===String(c.id)?'bg-espresso text-white':'bg-cream'}">${esc(c.name)}</button>`).join(''); }
function renderProducts(){const term=$('search').value.trim().toLocaleLowerCase('vi'); const list=state.products.filter(p=>(state.category==='all'||String(p.category_id)===String(state.category))&&p.name.toLocaleLowerCase('vi').includes(term));$('products').innerHTML=list.map(p=>`<button class="text-left border border-roast/10 bg-white rounded-2xl p-3 hover:border-caramel shadow-sm flex flex-col gap-2" data-variant="${p.variant_id}"><div class="h-20 bg-gradient-to-br from-roast to-espresso text-caramel rounded-xl flex items-center justify-center"><i data-lucide="coffee" class="w-7 h-7"></i></div><strong class="text-sm">${esc(p.name)}</strong><span class="text-xs text-roast/60">${esc(p.variant_name)}</span><strong class="text-caramel text-sm">${money(Number(p.base_price)+Number(p.extra_price))}</strong></button>`).join('')||'<div class="col-span-full text-sm text-roast/60">Không có món phù hợp.</div>';icons();}
function renderTables(){ $('tables').innerHTML=state.tables.map(t=>`<button data-table="${t.id}" class="rounded-2xl border p-4 text-left bg-white ${state.tableId===t.id?'selected':''}"><div class="font-extrabold">${esc(t.table_number)}</div><div class="text-xs mt-2 ${t.open_count?'text-amber-700':'text-green-700'}">${t.open_count?`${t.open_count} hóa đơn đang mở`:'Không có hóa đơn mở'}</div><div class="text-xs text-roast/60 mt-1">${t.capacity} chỗ · ${esc(t.status)}</div></button>`).join(''); }
let editingProduct=null;
function groupKind(name){const n=name.toLocaleLowerCase('vi');return n.includes('kích cỡ')?'size':n.includes('đường')?'sugar':n.includes('đá')?'ice':n.includes('topping')?'topping':null;}
function openCustomize(p){
 editingProduct=p;
 const groups=state.optionGroups.filter(g=>g.product_id===p.id&&groupKind(g.name));
 $('customize-title').textContent=p.name;
 $('customize-base').textContent=p.variant_name+' · '+money(Number(p.base_price)+Number(p.extra_price));
 $('customize-quantity').value=1;
 $('customize-options').innerHTML=groups.map(g=>{
  const values=state.optionValues.filter(v=>v.option_group_id===g.id);
  const multi=g.selection_type==='multiple';
  return `<fieldset data-group-id="${g.id}" class="border rounded-xl p-3"><legend class="px-1 font-bold text-sm">${esc(g.name)}</legend><div class="grid grid-cols-2 gap-2">${values.map(v=>`<label class="flex gap-2 items-center border rounded-lg p-2 text-xs cursor-pointer"><input data-option-id="${v.id}" type="${multi?'checkbox':'radio'}" name="opt-${g.id}" value="${v.id}"><span>${esc(v.name)}${Number(v.extra_price)?' +'+money(v.extra_price):''}</span></label>`).join('')}</div></fieldset>`;
 }).join('')||'<p class="text-sm text-roast/60">Món này chưa được cấu hình tùy chọn trong cơ sở dữ liệu.</p>';
 $('customize-modal').classList.remove('hidden'); updateCustomizeTotal();
}
function selectedOptions(){return [...$('customize-options').querySelectorAll('input:checked')].map(x=>Number(x.value));}
function updateCustomizeTotal(){if(!editingProduct)return;const opts=selectedOptions();const extra=state.optionValues.filter(v=>opts.includes(v.id)).reduce((n,v)=>n+Number(v.extra_price),0);$('customize-total').textContent=money((Number(editingProduct.base_price)+Number(editingProduct.extra_price)+extra)*Math.max(1,Number($('customize-quantity').value)||1));}
function addCustomized(){if(!editingProduct)return;const p=editingProduct;const ids=selectedOptions();const groups=state.optionGroups.filter(g=>g.product_id===p.id&&groupKind(g.name));for(const g of groups){const count=ids.filter(id=>state.optionValues.some(v=>v.id===id&&v.option_group_id===g.id)).length;if((g.is_required&&count===0)||(count<Number(g.min_select||0)))throw Error('Vui lòng chọn '+g.name);if(g.max_select!==null&&count>Number(g.max_select))throw Error('Vượt giới hạn '+g.name);}
const quantity=Math.floor(Number($('customize-quantity').value));if(!Number.isInteger(quantity)||quantity<1||quantity>99)throw Error('Số lượng từ 1 đến 99');const opts=state.optionValues.filter(v=>ids.includes(v.id));const price=Number(p.base_price)+Number(p.extra_price)+opts.reduce((n,v)=>n+Number(v.extra_price),0);const key=p.variant_id+':'+ids.slice().sort((a,b)=>a-b).join(',');const found=state.cart.find(x=>x.key===key);if(found){if(found.quantity+quantity>99)throw Error('Tối đa 99 món');found.quantity+=quantity;}else state.cart.push({key,variant_id:p.variant_id,name:p.name,variant:p.variant_name,option_value_ids:ids,option_names:opts.map(o=>o.name),price,quantity});$('customize-modal').classList.add('hidden');editingProduct=null;state.checkoutKey=null;renderOrders();}
function activeOrder(){return state.orders.find(o=>o.id===state.orderId)||null;}
function renderOrders(){const order=activeOrder();$('order-chips').innerHTML=state.orders.map(o=>`<button data-order="${o.id}" class="border rounded-xl px-3 py-2 text-xs shrink-0 ${o.id===state.orderId?'bg-espresso text-white':'bg-white'}"><strong>${esc(o.customer_name||o.order_code)}</strong><div>${o.customer_type==='group'?'Nhóm '+esc(o.group_code):'Đi riêng'} · ${money(o.due)} còn lại</div></button>`).join('')+`<button data-new-order="1" class="shrink-0 border border-dashed border-caramel rounded-xl px-3 py-2 text-xs font-bold">+ Hóa đơn mới</button>`;
$('new-order-details').classList.toggle('hidden',!!order);
$('order-label').textContent=order?`${order.order_code} · ${order.customer_type==='group'?'Mã nhóm '+order.group_code:'Hóa đơn riêng'}`:'Chưa chọn hóa đơn. Thêm món để tạo hóa đơn mới.';
$('order-status').textContent=order?.status||'Chưa có hóa đơn';
renderInvoiceItems();
const draftTotal=state.cart.reduce((sum,i)=>sum+i.price*i.quantity,0);$('total').textContent=money(Number(order?.total_amount||0)+draftTotal);$('paid').textContent=money(order?.paid);$('due').textContent=money(Number(order?.due||0)+draftTotal);
const canPay=!!state.tableId && (Number(order?.due||0)+draftTotal)>0 && !state.busy;$('pay-cash').disabled=!canPay;$('pay-cash').classList.toggle('opacity-50',!canPay);renderCart(); }
function renderInvoiceItems(){
 const order=activeOrder();
 const saved=(order?.items||[]).map(i=>`<div class="flex justify-between border-b py-3 gap-2"><div class="min-w-0"><strong>${esc(i.product_name)}</strong><div class="text-xs text-roast/70">${esc(i.variant_name||'')} · x${i.quantity} · ${esc(i.status)}${i.options?.length?' · '+i.options.map(o=>esc(o.option_name)).join(', '):''}</div></div><strong class="whitespace-nowrap">${money(i.line_total)}</strong></div>`);
 const pending=state.cart.map((i,idx)=>`<div class="flex justify-between border-b py-3 gap-2 bg-amber-50/60 rounded-lg px-2"><div class="min-w-0"><div class="flex items-center gap-2"><strong>${esc(i.name)}</strong><span class="text-[10px] text-amber-700">Chờ thanh toán</span></div><div class="text-xs text-roast/70">${esc(i.variant||'')}${i.option_names?.length?' · '+i.option_names.map(esc).join(', '):''} · ${money(i.price)} / món</div></div><div class="flex flex-col items-end gap-1"><strong>${money(i.price*i.quantity)}</strong><div class="flex items-center gap-2"><button data-minus="${idx}" aria-label="Giảm số lượng" class="px-2 bg-latte rounded">−</button><span>${i.quantity}</span><button data-plus="${idx}" aria-label="Tăng số lượng" class="px-2 bg-latte rounded">+</button></div></div></div>`);
 $('saved-items').innerHTML=[...saved,...pending].join('')||'<p class="text-roast/60">Chưa có món trong hóa đơn. Chọn món bên trái để thêm.</p>';

}
function renderCart(){renderInvoiceItems();}
async function refreshTable(){if(!state.tableId)return;const data=await request('/tables/'+state.tableId);state.orders=data.orders;if(!state.orders.some(o=>o.id===state.orderId))state.orderId=state.orders.length===1?state.orders[0].id:null;renderOrders();}
async function refreshTables(){state.tables=(await request('/tables')).tables;renderTables();}
async function selectTable(id){state.tableId=id;state.orderId=null;state.cart=[];state.checkoutKey=null;const t=state.tables.find(x=>x.id===id);$('table-label').textContent=t?.table_number||'Bàn';await refreshTable();view('menu');}
async function payCash(){
 if(state.busy)return;
 if(!state.tableId)throw Error('Vui lòng chọn bàn trước.');
 const order=activeOrder();
 if(!order&&!state.cart.length)throw Error('Chưa có món để thanh toán.');
 const due=Number(order?.due||0)+state.cart.reduce((sum,i)=>sum+i.price*i.quantity,0);
 const received=Number($('received').value);
 if(!Number.isFinite(received)||received<due)throw Error('Tiền khách đưa phải đủ số tiền hóa đơn ('+money(due)+').');
 const name=$('customer-name').value.trim();
 if(!order&&!name)throw Error('Nhập tên khách trong mục Tạo hóa đơn mới.');
 if(!confirm('Xác nhận thu '+money(due)+' tiền mặt và gửi món mới sang Barista?'))return;
 state.checkoutKey ||= (window.crypto?.randomUUID?.() || 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g,c=>{const r=Math.random()*16|0;return(c==='x'?r:(r&3|8)).toString(16)}));
 state.busy=true;renderOrders();
 try{
  const result=await request('/checkout',{method:'POST',body:JSON.stringify({
   checkout_key:state.checkoutKey,table_id:state.tableId,order_id:state.orderId||null,
   customer_name:order?null:name,customer_type:order?null:$('customer-type').value,
   items:state.cart.map(i=>({variant_id:i.variant_id,quantity:i.quantity,option_value_ids:i.option_value_ids||[]})),
   cash_received:received
  })});
  state.checkoutKey=null;state.cart=[];state.orderId=null;
  $('received').value='';$('customer-name').value='';
  await Promise.all([refreshTable(),refreshTables()]);
  toast('Thanh toán thành công · Tiền thối '+money(result.change)+' · Đã gửi '+(result.new_item_ids?.length||0)+' dòng món mới sang Barista.');
 }finally{state.busy=false;renderOrders();}
}
async function guard(fn){try{await fn();}catch(e){toast(e.message);}}
document.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;if(b.dataset.category!==undefined){state.category=b.dataset.category;renderCategories();renderProducts();}if(b.dataset.variant){const p=state.products.find(x=>String(x.variant_id)===b.dataset.variant);if(p)openCustomize(p);}if(b.dataset.table)guard(()=>selectTable(Number(b.dataset.table)));if(b.dataset.order) {state.orderId=Number(b.dataset.order);state.cart=[];state.checkoutKey=null;renderOrders();}if(b.dataset.newOrder){state.orderId=null;state.cart=[];state.checkoutKey=null;renderOrders();}if(b.dataset.plus!==undefined){state.cart[Number(b.dataset.plus)].quantity++;state.checkoutKey=null;renderOrders();}if(b.dataset.minus!==undefined){const i=Number(b.dataset.minus);state.cart[i].quantity--;if(!state.cart[i].quantity)state.cart.splice(i,1);state.checkoutKey=null;renderOrders();}});
// Lịch sử hóa đơn: tìm kiếm, phân trang, xem món và các lần thanh toán.
let invoicePage = 1, invoiceLastPage = 1;
async function loadInvoices(page = 1) {
 const params = new URLSearchParams({page:String(page),status:$('invoice-status').value});
 const search=$('invoice-search').value.trim(); if(search)params.set('search',search);
 if($('invoice-from').value)params.set('date_from',$('invoice-from').value);
 if($('invoice-to').value)params.set('date_to',$('invoice-to').value);
 $('invoice-list').textContent='Đang tải hóa đơn...';
 const result=await request('/invoices?'+params.toString());
 invoicePage=result.current_page; invoiceLastPage=result.last_page;
 $('invoice-page-label').textContent=`Trang ${invoicePage}/${invoiceLastPage} · ${result.total} hóa đơn`;
 $('invoice-prev').disabled=invoicePage<=1; $('invoice-next').disabled=invoicePage>=invoiceLastPage;
 $('invoice-list').innerHTML=result.data.map(o=>`<button data-invoice-id="${o.id}" class="w-full text-left border rounded-xl p-3 hover:bg-cream flex flex-wrap justify-between gap-2"><div><strong>${esc(o.order_code)}</strong><div class="text-xs text-roast/60">${esc(o.customer_name||'Khách tại quầy')} · ${esc(o.table_number||'Mang đi')} ${o.group_code?'· Nhóm '+esc(o.group_code):''}</div><div class="text-xs text-roast/60">${esc(o.created_at||'')}</div></div><div class="text-right"><div class="font-bold">${money(o.total_amount)}</div><div class="text-xs">Đã thu ${money(o.paid_amount)} · Còn ${money(Math.max(0,Number(o.total_amount)-Number(o.paid_amount)))}</div><div class="text-xs font-semibold text-caramel">${esc(o.status)}</div></div></button>`).join('')||'<p class="text-roast/60 text-sm p-4">Không tìm thấy hóa đơn.</p>';
}
async function showInvoiceDetail(id){
 $('invoice-detail-modal').classList.remove('hidden'); $('invoice-detail-body').textContent='Đang tải...';
 try{
 const d=await request('/invoices/'+id); const o=d.order;
 $('invoice-detail-title').textContent='Hóa đơn '+o.order_code;
 const items=d.items.map(i=>`<div class="border-b py-2 flex justify-between gap-3"><div><strong>${esc(i.product_name)}</strong><div class="text-xs text-roast/60">${esc(i.variant_name||'')} · SL ${i.quantity} · ${esc(i.status)}</div>${i.options.map(v=>`<div class="text-xs text-roast/60">${esc(v.option_group_name)}: ${esc(v.option_name)}</div>`).join('')}</div><strong>${money(i.line_total)}</strong></div>`).join('');
 const payments=d.payments.map(v=>`<div class="flex justify-between gap-2 border-b py-2"><span>${esc(v.payment_code)} · ${v.method==='cash'?'Tiền mặt':'VietQR'} · ${esc(v.status)}<div class="text-xs text-roast/60">${esc(v.paid_at||'')}</div></span><strong>${money(v.amount)}</strong></div>`).join('');
 $('invoice-detail-body').innerHTML=`<div class="bg-cream rounded-xl p-3 space-y-1"><div>Khách: <strong>${esc(o.customer_name||'Khách tại quầy')}</strong></div><div>Bàn: ${esc(o.table_number||'Mang đi')} ${o.group_code?'· Nhóm '+esc(o.group_code):''}</div><div>Trạng thái: ${esc(o.status)} · Nguồn: ${esc(o.source)}</div><div>Ngày tạo: ${esc(o.created_at||'')}</div></div><h3 class="font-bold">Các món</h3>${items||'<p>Không có món</p>'}<div class="space-y-1 border-t pt-3"><div class="flex justify-between"><span>Tạm tính</span><strong>${money(o.subtotal)}</strong></div><div class="flex justify-between"><span>Giảm giá</span><strong>${money(o.discount_total)}</strong></div><div class="flex justify-between"><span>Tổng tiền</span><strong>${money(o.total_amount)}</strong></div><div class="flex justify-between"><span>Đã thu</span><strong>${money(d.paid_amount)}</strong></div><div class="flex justify-between"><span>Còn lại</span><strong>${money(d.due_amount)}</strong></div></div><h3 class="font-bold">Lịch sử thanh toán</h3>${payments||'<p>Chưa có giao dịch</p>'}`;
 }catch(e){$('invoice-detail-body').textContent=e.message;}
}
$('tab-invoices').onclick=()=>{$('invoices-modal').classList.remove('hidden');guard(()=>loadInvoices(1));};
$('invoices-close').onclick=()=>$('invoices-modal').classList.add('hidden');
$('invoice-detail-close').onclick=()=>$('invoice-detail-modal').classList.add('hidden');
$('invoice-prev').onclick=()=>guard(()=>loadInvoices(invoicePage-1));
$('invoice-next').onclick=()=>guard(()=>loadInvoices(invoicePage+1));
$('invoice-list').onclick=e=>{const b=e.target.closest('[data-invoice-id]');if(b)guard(()=>showInvoiceDetail(b.dataset.invoiceId));};
$('invoice-status').onchange=()=>guard(()=>loadInvoices(1));
$('invoice-from').onchange=()=>guard(()=>loadInvoices(1));
$('invoice-to').onchange=()=>guard(()=>loadInvoices(1));
let invoiceSearchTimer;
$('invoice-search').oninput=()=>{clearTimeout(invoiceSearchTimer);invoiceSearchTimer=setTimeout(()=>guard(()=>loadInvoices(1)),300);};
$('customize-close').onclick=()=>{$('customize-modal').classList.add('hidden');editingProduct=null;};$('customize-options').addEventListener('change',updateCustomizeTotal);$('customize-quantity').addEventListener('input',updateCustomizeTotal);$('customize-add').onclick=()=>guard(async()=>addCustomized());
$('tab-menu').onclick=()=>view('menu');$('tab-tables').onclick=()=>{guard(refreshTables);view('tables');};$('choose-table').onclick=()=>{guard(refreshTables);view('tables');};$('search').oninput=renderProducts;$('pay-cash').onclick=()=>guard(payCash);
(async()=>{try{const data=await request('/bootstrap');state.products=data.products;state.categories=data.categories;state.optionGroups=data.option_groups||[];state.optionValues=data.option_values||[];state.tables=data.tables;renderCategories();renderProducts();renderTables();renderOrders();icons();}catch(e){toast('Không tải được dữ liệu: '+e.message);}})();
})();
