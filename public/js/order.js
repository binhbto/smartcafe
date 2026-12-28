'use strict';
const cfg=window.CUSTOMER_CONFIG;
const api=`/order/table/${encodeURIComponent(cfg.token)}`;
const $=id=>document.getElementById(id);
const money=n=>new Intl.NumberFormat('vi-VN').format(Math.round(n))+' ₫';
const escapeHtml=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let data=null,cart=[],current=null,cat='all',customer='',orderId=null,poll=null,submitting=false;
function toast(s){$('toast').textContent=s;$('toast').style.display='block';setTimeout(()=>$('toast').style.display='none',3500)}
function closeModal(id){$(id).classList.remove('show')}
function showModal(id){$(id).classList.add('show')}
async function json(url,options={}){const r=await fetch(url,{credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':cfg.csrf},...options});const d=await r.json().catch(()=>({}));if(!r.ok)throw new Error(d.message||Object.values(d.errors||{})[0]?.[0]||`Lỗi HTTP ${r.status}`);return d}
(async()=>{try{data=await json(api+'/bootstrap');$('table').textContent=data.table.table_number;renderCategories()}catch(e){$('welcome').innerHTML='<h2>Không thể tải thực đơn</h2><p class="error">'+escapeHtml(e.message)+'</p>'}})();
function begin(){customer=$('customerName').value.trim();if(!customer)return toast('Vui lòng nhập tên khách hàng');$('welcome').classList.add('hidden');$('menuSection').classList.remove('hidden');$('hello').textContent=customer;renderMenu();renderCart()}
function renderCategories(){$('categories').innerHTML=[{id:'all',name:'Tất cả'},...data.categories].map(c=>`<button class="cat ${String(cat)===String(c.id)?'active':''}" onclick="setCategory('${c.id}')">${escapeHtml(c.name)}</button>`).join('')}
function setCategory(id){cat=id;renderCategories();renderMenu()}
function customerPriceHtml(product) {

    const variant = product.variants?.[0];

    const price = Number(product.base_price)
        + Number(variant?.extra_price || 0);

    const promo = product.promotion;

    if (
        promo?.promotion_id &&
        price >= Number(promo.min_order_amount || 0)
    ) {
        return `
            <div>
                <span class="old-price">
                    ${money(price)}
                </span>

                <span class="sale-price">
                    ${money(promo.total_amount)}
                </span>
            </div>
        `;
    }

    return `<span class="price">${money(price)}</span>`;
}
function renderMenu(){const q=$('search').value.toLocaleLowerCase('vi');const p=data.products.filter(p=>(cat==='all'||String(p.category_id)===cat)&&(p.name+' '+(p.description||'')).toLocaleLowerCase('vi').includes(q));$('products').innerHTML=p.map(x=>`<button class="product" ${!Number(x.available)?'disabled':''} onclick="customize(${Number(x.id)})">${x.promotion?.promotion_id
    ? '<span class="promotion-tag">Khuyến mãi</span>'
    : ''
}<h3>${escapeHtml(x.name)}</h3><p>${escapeHtml(x.description||'')}</p><div class="row">${customerPriceHtml(x)}<strong>${Number(x.available)?'+ Chọn món':'Tạm hết'}</strong></div></button>`).join('')||'<p>Không có món phù hợp.</p>'}
function customize(id,index=null){const p=data.products.find(p=>Number(p.id)===Number(id));if(!p||!Number(p.available))return;const existing=index===null?null:cart[index];current={p,index,variantId:existing?.variantId??(p.variants[0]?.id??null),selected:[...(existing?.selected||[])],qty:existing?.qty??1};$('customTitle').textContent=p.name;$('itemNote').value=existing?.note||'';renderOptions();showModal('customModal')}
function renderOptions(){let h='';const p=current.p;if(p.variants.length){h+='<h3>Chọn kích cỡ</h3>';h+=p.variants.map(v=>`<button class="chip ${String(current.variantId)===String(v.id)?'on':''}" onclick="chooseVariant(${Number(v.id)})">${escapeHtml(v.name)} (+${money(v.extra_price)})</button>`).join('')}
for(const g of p.groups){h+=`<h3>${escapeHtml(g.name)} ${g.is_required?'*':''}</h3>`;h+=g.values.map(v=>`<button class="chip ${current.selected.includes(Number(v.id))?'on':''}" onclick="chooseOption(${Number(g.id)},${Number(v.id)})">${escapeHtml(v.name)} ${Number(v.extra_price)?'+'+money(v.extra_price):''}</button>`).join('')}
$('customBody').innerHTML=h;$('qty').textContent=current.qty;$('customPrice').textContent=money(priceOf(current))}
function chooseVariant(id){current.variantId=id;renderOptions()}
function chooseOption(gid,id){const g=current.p.groups.find(g=>Number(g.id)===gid);const same=g.values.map(v=>Number(v.id));if(current.selected.includes(id)){current.selected=current.selected.filter(v=>v!==id)}else{if(g.selection_type==='single')current.selected=current.selected.filter(v=>!same.includes(v));current.selected.push(id)}renderOptions()}
function quantity(d){current.qty=Math.max(1,Math.min(30,current.qty+d));renderOptions()}
function priceOf(x){const v=x.p.variants.find(v=>String(v.id)===String(x.variantId));let options=0;for(const g of x.p.groups)for(const val of g.values)if(x.selected.includes(Number(val.id)))options+=Number(val.extra_price);return (Number(x.p.base_price)+Number(v?.extra_price||0)+options)*x.qty}
function addToCart(){for(const g of current.p.groups){const n=g.values.filter(v=>current.selected.includes(Number(v.id))).length;const min=Math.max(Number(g.min_select),Number(g.is_required)?1:0),max=g.selection_type==='single'?1:(g.max_select??999);if(n<min||n>max)return toast('Vui lòng chọn đúng số tùy chọn: '+g.name)}const item={...current,note:$('itemNote').value.trim()};if(item.index===null)cart.push(item);else cart[item.index]=item;closeModal('customModal');renderCart();toast('Đã cập nhật giỏ hàng')}
let customerQuote = null;
let customerQuoteVersion = 0;

function customerCartPayload() {

    return cart.map(x => ({
        product_id: Number(x.p.id),

        variant_id: x.variantId
            ? Number(x.variantId)
            : null,

        option_value_ids: x.selected,
        quantity: x.qty,
        note: x.note
    }));
}

async function refreshCustomerQuote() {

    const version = ++customerQuoteVersion;

    customerQuote = null;

    $('submitBtn').disabled = true;

    const subtotalIds = [
        'customerSubtotalDesktop',
        'customerSubtotalFull'
    ];

    const discountIds = [
        'customerDiscountDesktop',
        'customerDiscountFull'
    ];

    const promotionIds = [
        'customerPromoDesktop',
        'customerPromoFull'
    ];

    const totalIds = [
        'totalDesktop',
        'totalFull',
        'mobileTotal'
    ];

    if (!cart.length) {

        [...subtotalIds, ...discountIds, ...totalIds]
            .forEach(id => $(id).textContent = money(0));

        promotionIds.forEach(id => $(id).textContent = '');

        return;
    }

    totalIds.forEach(id => {
        $(id).textContent = 'Đang tính...';
    });

    promotionIds.forEach(id => {
        $(id).textContent = '';
    });

    try {

       const result = await json(api + '/quote', {
    method: 'POST',

    body: JSON.stringify({
        items: customerCartPayload()
    })
});

        if (version !== customerQuoteVersion) return;

        customerQuote = result;

        subtotalIds.forEach(id => {
            $(id).textContent = money(result.subtotal);
        });

        discountIds.forEach(id => {
            $(id).textContent =
                Number(result.discount_amount) > 0
                    ? '-' + money(result.discount_amount)
                    : money(0);
        });

        totalIds.forEach(id => {
            $(id).textContent = money(result.total_amount);
        });

        promotionIds.forEach(id => {
            $(id).textContent = result.promotion_name
                ? '✓ Đã áp dụng: ' + result.promotion_name
                : '';
        });

        $('submitBtn').disabled = submitting;

    } catch (e) {

        if (version !== customerQuoteVersion) return;

        totalIds.forEach(id => {
            $(id).textContent = '—';
        });

        toast(e.message);
    }
}
function renderCart(){const total=cart.reduce((s,x)=>s+priceOf(x),0),count=cart.reduce((s,x)=>s+x.qty,0);$('cartDesktop').innerHTML=cart.map(x=>`<div class="line"><strong>${x.qty} × ${escapeHtml(x.p.name)}</strong><div class="small">${money(priceOf(x))}</div></div>`).join('')||'<p class="small">Chưa có món nào.</p>';$('totalDesktop').textContent=money(total);$('mobileTotal').textContent=money(total);$('mobileCount').textContent=count+' món · Xem giỏ hàng';$('mobileCart').classList.toggle('hidden',!count||!$('orderSection').classList.contains('hidden'));$('totalFull').textContent=money(total);$('cartFull').innerHTML=cart.map((x,i)=>`<div class="line"><div class="row"><strong>${x.qty} × ${escapeHtml(x.p.name)}</strong><span>${money(priceOf(x))}</span></div><div class="small">${escapeHtml(x.p.variants.find(v=>String(v.id)===String(x.variantId))?.name||'')} ${x.p.groups.flatMap(g=>g.values.filter(v=>x.selected.includes(Number(v.id))).map(v=>v.name)).map(escapeHtml).join(' · ')}</div><div class="small">${escapeHtml(x.note)}</div><button class="chip" onclick="editCart(${i})">Sửa</button><button class="chip" onclick="removeCart(${i})">Xóa</button></div>`).join('')||'<p>Giỏ hàng trống</p>';refreshCustomerQuote();}
function openCart(){renderCart();showModal('cartModal')}
function editCart(i){closeModal('cartModal');customize(cart[i].p.id,i)}
function removeCart(i){cart.splice(i,1);renderCart()}
async function submitOrder() {

    if (submitting) return;

    if (!cart.length) {
        return toast('Giỏ hàng đang trống');
    }

    if (!customerQuote) {
        return toast('Vui lòng chờ hệ thống tính lại tổng tiền.');
    }

    submitting = true;
    $('submitBtn').disabled = true;

    try {

        const r = await json(api + '/orders', {
            method: 'POST',

            body: JSON.stringify({
                customer_name: customer,
                items: customerCartPayload(),
                expected_total: customerQuote.total_amount
            })
        });

        orderId = r.order_id;

        closeModal('cartModal');

        $('menuSection').classList.add('hidden');
        $('orderSection').classList.remove('hidden');
        $('mobileCart').classList.add('hidden');

        $('orderInfo').textContent =
            'Mã đơn: #' + orderId +
            ' · Tổng: ' + money(r.total_amount);

        cart = [];
        customerQuote = null;

        renderCart();

        await refreshStatus();

        if (poll) clearInterval(poll);

        poll = setInterval(refreshStatus, 8000);

    } catch (e) {

        toast(e.message);

        await refreshCustomerQuote();

    } finally {

        submitting = false;

        $('submitBtn').disabled =
            !customerQuote || !cart.length;
    }
}
async function refreshStatus(){if(!orderId)return;try{const s=await json('/order/orders/'+orderId+'/status');$('orderInfo').textContent='Mã đơn: '+s.order_code;let label='Chờ thanh toán tại quầy';if(s.paid){label=s.served?'Đã phục vụ':s.preparation_status==='ready'?'Đã pha chế xong':s.preparation_status==='brewing'?'Đang pha chế':'Đã thanh toán · Chờ Barista'}if(s.order_status==='cancelled')label='Đơn đã hủy';$('orderStatus').textContent=label;if(s.paid)document.querySelector('#orderSection .note').textContent='Trạng thái được cập nhật từ hệ thống. Cảm ơn bạn đã đặt món!';if(s.served||s.order_status==='cancelled'){clearInterval(poll);poll=null}}catch(e){console.warn(e.message)}}
function newOrder(){if(poll){clearInterval(poll);poll=null}orderId=null;$('orderSection').classList.add('hidden');$('menuSection').classList.remove('hidden');renderMenu();renderCart()}
