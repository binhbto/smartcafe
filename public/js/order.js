'use strict';
const cfg=window.CUSTOMER_CONFIG;
const api=`/order/table/${encodeURIComponent(cfg.token)}`;
const $=id=>document.getElementById(id);
const money=n=>new Intl.NumberFormat('vi-VN').format(Math.round(n))+' ₫';
const escapeHtml=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
let data=null,cart=[],current=null,cat='all',customer='',poll=null,submitting=false;
function toast(s){$('toast').textContent=s;$('toast').style.display='block';setTimeout(()=>$('toast').style.display='none',3500)}
function closeModal(id){$(id).classList.remove('show')}
function showModal(id){$(id).classList.add('show')}
async function json(url,options={}){const r=await fetch(url,{credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':cfg.csrf},...options});const d=await r.json().catch(()=>({}));if(!r.ok)throw new Error(d.message||Object.values(d.errors||{})[0]?.[0]||`Lỗi HTTP ${r.status}`);return d}
(async () => {

    try {

        const result = await json(api + '/orders', {
            cache: 'no-store'
        });

        $('table').textContent = result.table_number;

        if (result.active) {

            customer = result.customer_name;

            if (result.orders?.length) {

                await showCustomerOrders(result);

            } else {

                await newOrder();
            }

        } else {

            $('welcome').classList.remove('hidden');
        }

    } catch (e) {

        $('welcome').classList.remove('hidden');

        toast(e.message);

    } finally {

        $('customerLoading').classList.add('hidden');
    }

})();
async function begin() {

    const name = $('customerName').value.trim();

    if (!name) {
        return toast('Vui lòng nhập tên khách hàng');
    }

    try {

        const result = await json(api + '/session', {

            method: 'POST',

            body: JSON.stringify({
                customer_name: name
            })
        });

        customer = result.customer_name;

        if (result.order_ids?.length) {

            await showCustomerOrders();

        } else {

            await newOrder();
        }

    } catch (e) {

        toast(e.message);
    }
}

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

    const messages = [];

    if (result.merge_order_id) {
        messages.push(
            'Gọi thêm vào đơn ' +
            result.merge_order_code
        );

        messages.push(
            'Đơn trước: ' +
            money(result.existing_total)
        );

        messages.push(
            'Món gọi thêm: ' +
            money(result.cart_subtotal)
        );

        messages.push(
            'Số tiền phía trên là tổng đơn sau khi gộp.'
        );
    }

    if (result.promotion_name) {
        messages.push(
            '✓ Đã áp dụng: ' +
            result.promotion_name
        );
    }

    $(id).textContent = messages.join(' · ');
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
function renderCart(){const total=cart.reduce((s,x)=>s+priceOf(x),0),count=cart.reduce((s,x)=>s+x.qty,0);$('cartDesktop').innerHTML=cart.map(x=>`<div class="line"><strong>${x.qty} × ${escapeHtml(x.p.name)}</strong><div class="small">${money(priceOf(x))}</div></div>`).join('')||'<p class="small">Chưa có món nào.</p>';$('totalDesktop').textContent=money(total);$('mobileTotal').textContent=money(total);const hasOrders =
    !$('customerViewOrders').classList.contains('hidden');

$('mobileCount').textContent = count > 0
    ? count + ' món · Xem giỏ hàng'
    : 'Xem đơn hàng đã đặt';

$('mobileCart').classList.toggle(
    'hidden',
    (!count && !hasOrders) ||
    !$('orderSection').classList.contains('hidden') ||
    $('menuSection').classList.contains('hidden')
);$('totalFull').textContent=money(total);$('cartFull').innerHTML=cart.map((x,i)=>`<div class="line"><div class="row"><strong>${x.qty} × ${escapeHtml(x.p.name)}</strong><span>${money(priceOf(x))}</span></div><div class="small">${escapeHtml(x.p.variants.find(v=>String(v.id)===String(x.variantId))?.name||'')} ${x.p.groups.flatMap(g=>g.values.filter(v=>x.selected.includes(Number(v.id))).map(v=>v.name)).map(escapeHtml).join(' · ')}</div><div class="small">${escapeHtml(x.note)}</div><button class="chip" onclick="editCart(${i})">Sửa</button><button class="chip" onclick="removeCart(${i})">Xóa</button></div>`).join('')||'<p>Giỏ hàng trống</p>';refreshCustomerQuote();}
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

                expected_total: customerQuote.total_amount,

                expected_merge_revision:
                    customerQuote.merge_revision ?? null
            })
        });

        cart = [];

        customerQuote = null;

        closeModal('cartModal');

        renderCart();

        $('customerViewOrders').classList.remove('hidden');

        toast(
            r.merged
                ? 'Đã gọi thêm món vào đơn hiện tại.'
                : 'Đặt món thành công.'
        );

        submitting = false;

        await showCustomerOrders();

    } catch (e) {

        toast(e.message);

        await refreshCustomerQuote();

    } finally {

        submitting = false;

        $('submitBtn').disabled =
            !customerQuote || !cart.length;
    }
}
let creatingCustomerQr = false;
let statusVersion = 0;
let statusRequest = null;
let lastOrdersSignature = '';
let customerOrderFilter = 'all';

let customerOrdersCache = [];
function setCustomerOrderFilter(filter) {

    if (!['all', 'unpaid', 'paid'].includes(filter)) {
        return;
    }

    customerOrderFilter = filter;

    renderCustomerOrders(customerOrdersCache);
}
function customerOrderLabel(s) {

    if (s.order_status === 'cancelled') {
        return 'Đơn đã hủy';
    }

    if (s.paid) {

        if (s.served) {
            return 'Đã phục vụ';
        }

        if (s.preparation_status === 'ready') {
            return 'Đã pha chế xong';
        }

        if (s.preparation_status === 'brewing') {
            return 'Đang pha chế';
        }

        return 'Đã thanh toán · Chờ pha chế';
    }

    if (s.payment_request) {
        return 'Đang chờ xác nhận chuyển khoản';
    }

    return 'Chờ thanh toán';
}

function renderCustomerPayment(s) {

    if (s.order_status === 'cancelled') {
        return '';

   }
if (s.paid) {
    return '';
}
    const payment = s.payment_request;

    if (payment) {

        return `
            <div class="customer-qr-box">

                <p>Số tiền cần thanh toán</p>

                <h2 style="color:#79513b;font-size:26px;">
                    ${money(payment.amount)}
                </h2>

                <img
                    src="${escapeHtml(payment.qr_url)}"
                    alt="Mã VietQR"
                    referrerpolicy="no-referrer">

                <h3>
                    ${escapeHtml(payment.bank_name)}
                </h3>

                <p>Số tài khoản</p>

                <strong>
                    ${escapeHtml(payment.account_number)}
                </strong>

                <p>
                    ${escapeHtml(payment.account_name)}
                </p>

                <p>Nội dung chuyển khoản</p>

                <strong>
                    ${escapeHtml(payment.reference_code)}
                </strong>

                <p class="note">
                    Vui lòng chuyển đúng số tiền
                    và nội dung chuyển khoản.
                </p>

            </div>
        `;
    }

    if (s.has_pending_qr) {
        return `
            <p class="note">
                QR cần được đối soát.
                Vui lòng liên hệ thu ngân.
            </p>
        `;
    }

    if (s.qr_enabled) {

        return `
            <p class="note">
                Bạn có thể thanh toán bằng VietQR
                hoặc thanh toán tại quầy.
            </p>

            <button
                class="btn full customer-qr-create"
                onclick="createCustomerQr(${Number(s.order_id)})">

                Thanh toán bằng VietQR

            </button>
        `;
    }

    return `
        <p class="note">
            Vui lòng thanh toán tại quầy thu ngân.
        </p>
    `;
}
function formatCustomerDate(value) {

    if (!value) return '';

    const match = String(value).match(
        /^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/
    );

    if (!match) return String(value);

    return `${match[4]}:${match[5]} · ${match[3]}/${match[2]}/${match[1]}`;
}
function renderCustomerOrders(orders) {

    customerOrdersCache = orders;

    const unpaidOrders = orders.filter(o =>
        !o.paid &&
        o.order_status !== 'cancelled'
    );

    const paidOrders = orders.filter(o =>
        o.paid &&
        o.order_status !== 'cancelled'
    );

    const filteredOrders =
        customerOrderFilter === 'unpaid'
            ? unpaidOrders
            : customerOrderFilter === 'paid'
                ? paidOrders
                : orders;

    $('customerFilterAll').textContent =
        `Tất cả (${orders.length})`;

    $('customerFilterUnpaid').textContent =
        `Chưa thanh toán (${unpaidOrders.length})`;

    $('customerFilterPaid').textContent =
        `Đã thanh toán (${paidOrders.length})`;

    const filters = {
        customerFilterAll: 'all',
        customerFilterUnpaid: 'unpaid',
        customerFilterPaid: 'paid'
    };

    Object.entries(filters).forEach(([id, value]) => {

        const active = value === customerOrderFilter;

        $(id).classList.toggle('active', active);

        $(id).setAttribute('aria-pressed', String(active));
    });

    $('customerOrderCount').textContent =
        `${filteredOrders.length}/${orders.length} đơn hàng`;

    $('customerViewOrders').classList.toggle(
        'hidden',
        !orders.length
    );

    const signature = JSON.stringify([
        customerOrderFilter,
        orders
    ]);

    if (signature === lastOrdersSignature) {
        return;
    }

    lastOrdersSignature = signature;

    $('customerOrdersList').innerHTML = filteredOrders.map(s => {

        const cancelled =
            s.order_status === 'cancelled';

        const statusClass = cancelled
            ? 'cancelled'
            : s.preparation_status === 'brewing' && s.paid
                ? 'brewing'
                : s.paid ? 'paid' : '';

        return `

            <div class="customer-order-card">

                <div class="customer-order-head">

                    <div>

                        <div class="customer-order-code">
                            ${escapeHtml(s.order_code)}
                        </div>

                        <div class="customer-order-time">
                            ${escapeHtml(formatCustomerDate(s.created_at))}
                        </div>

                    </div>

                    <span class="order-state ${statusClass}">

                        ${customerOrderLabel(s)}

                    </span>

                </div>

                ${(s.items || []).map(item => `

                    <div class="customer-item">

                        <div class="row">

                            <div>

                                <div class="customer-item-name">
                                    ${escapeHtml(item.product_name)}
                                </div>

                                <div class="small">

                                    ${escapeHtml(item.variant_name || '')}
                                    · SL: ${item.quantity}
                                    ${item.status === 'cancelled'
                                        ? ' · Đã hủy'
                                        : ''}

                                </div>

                                <div class="small">
                                    ${escapeHtml(item.note || '')}
                                </div>

                            </div>

                            <strong>
                                ${money(item.line_total)}
                            </strong>

                        </div>

                    </div>

                `).join('')}

                <div class="customer-summary">

                    <div class="row">
                        <span>Tạm tính</span>
                        <strong>${money(s.subtotal)}</strong>
                    </div>

                    <div class="row" style="color:#059669;">
                        <span>Khuyến mãi</span>
                        <strong>-${money(s.discount_total)}</strong>
                    </div>

                </div>

                <div class="customer-total-box ${s.paid ? 'paid' : ''}">

                    <div class="row">

                        <strong>
                            ${cancelled
                                ? 'Giá trị đơn đã hủy'
                                : s.paid
                                    ? 'Đã thanh toán'
                                    : 'Tổng thanh toán'}
                        </strong>

                        <strong class="cart-total">

                            ${money(s.total_amount)}

                        </strong>

                    </div>

                    ${!cancelled && !s.paid &&
                        Number(s.remaining_amount) !== Number(s.total_amount)
                        ? `
                            <div class="small" style="margin-top:8px;">
                                Còn phải thanh toán:
                                ${money(s.remaining_amount)}
                            </div>
                          `
                        : ''}

                </div>

                ${renderCustomerPayment(s)}

            </div>
        `;

    }).join('') || `
    <div class="customer-orders-empty">
        Không có đơn hàng thuộc trạng thái này.
    </div>
`;
}

async function refreshStatus(force = false) {

    if (
        creatingCustomerQr ||
        $('orderSection').classList.contains('hidden')
    ) {
        return;
    }

    if (statusRequest && !force) {
        return;
    }

    const request = Symbol();

    statusRequest = request;

    const version = ++statusVersion;

    try {

        const result = await json(
            api + '/orders',
            {
                cache: 'no-store'
            }
        );

        if (version !== statusVersion) {
            return;
        }

        if (!result.active) {

            clearInterval(poll);
            poll = null;

            location.reload();

            return;
        }

        renderCustomerOrders(result.orders || []);

    } catch (e) {

        if (version === statusVersion) {

            console.warn(e.message);

            toast('Không thể cập nhật trạng thái đơn hàng.');
        }

    } finally {

        if (statusRequest === request) {
            statusRequest = null;
        }
    }
}

async function showCustomerOrders(snapshot = null) {

    if (creatingCustomerQr || submitting) {
        return;
    }

    $('welcome').classList.add('hidden');
    $('menuSection').classList.add('hidden');
    $('mobileCart').classList.add('hidden');

    $('orderSection').classList.remove('hidden');

    lastOrdersSignature = '';

    $('customerOrdersList').textContent = 'Đang tải đơn hàng...';

    if (poll) {
        clearInterval(poll);
    }

    if (snapshot) {
        renderCustomerOrders(snapshot.orders || []);
    } else {
        await refreshStatus(true);
    }

    if (!$('orderSection').classList.contains('hidden')) {
        poll = setInterval(refreshStatus, 8000);
    }
}

async function createCustomerQr(id) {

    if (!id || creatingCustomerQr) {
        return;
    }

    creatingCustomerQr = true;

    ++statusVersion;

    $('customerNewOrder').disabled = true;

    document.querySelectorAll('.customer-qr-create')
        .forEach(button => button.disabled = true);

    try {

        await json(
            '/order/orders/' + id + '/payment/qr',
            {
                method: 'POST'
            }
        );

    } catch (e) {

        toast(e.message);

    } finally {

        creatingCustomerQr = false;

        $('customerNewOrder').disabled = false;

        document.querySelectorAll('.customer-qr-create')
            .forEach(button => button.disabled = false);

        await refreshStatus(true);
    }
}
async function loadCustomerMenu() {

    if (data) return;

    data = await json(api + '/bootstrap');

    $('table').textContent = data.table.table_number;

    renderCategories();
}
async function newOrder() {

    if (creatingCustomerQr || submitting) {
        return;
    }

    $('customerNewOrder').disabled = true;

    try {

        if (!data) {
            $('customerLoading').classList.remove('hidden');

            await loadCustomerMenu();
        }

        if (poll) {
            clearInterval(poll);
            poll = null;
        }

        ++statusVersion;

        lastOrdersSignature = '';

        $('customerOrdersList').innerHTML = '';

        $('welcome').classList.add('hidden');
        $('orderSection').classList.add('hidden');
        $('menuSection').classList.remove('hidden');

        $('hello').textContent = customer;

        renderMenu();
        renderCart();

    } catch (e) {

        toast(e.message);

    } finally {

        $('customerLoading').classList.add('hidden');

        $('customerNewOrder').disabled = false;
    }
}
