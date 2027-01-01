// ================= DỮ LIỆU SẢN PHẨM & LOGIC JAVASCRIPT POS =================
const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const posProducts = window.posProducts || [];
const posTables = window.posTables || [];
const posStoreUrl = window.posStoreUrl || '/cashier/pos';

// Trạng thái POS hiện tại
let currentTableId = window.posEditing?.table_id ?? null; // null = mang đi; số = bàn
let currentTableName = 'Mang đi';
let cart = []; // Mảng item trong giỏ
let cartQuote = null;
let quoteVersion = 0;
let customProduct = null;
let customVariant = null;
let customQuantity = 1;

// 1. Khởi tạo
document.addEventListener('DOMContentLoaded', () => {
    renderCartUI();
});

// 2. Chọn Bàn / Mang đi dạng Chip
function selectTable(tableId, tableName) {
    if (window.posEditing) return;
    currentTableId = tableId;
    currentTableName = tableName;

    // Cập nhật class active cho chip
    document.querySelectorAll('.pos-table-chip').forEach(c => c.classList.remove('active'));
    if (tableId === null) {
        const chip = document.getElementById('chipTakeaway');
        if (chip) chip.classList.add('active');
        document.getElementById('selectedLocationText').textContent = '🛍 Mang đi (Takeaway)';
        document.getElementById('selectedLocationText').style.background = '#dcfce7';
        document.getElementById('selectedLocationText').style.color = '#166534';
        document.getElementById('cartHeaderBadge').textContent = '🛍 Mang đi';
        document.getElementById('cartHeaderBadge').style.background = '#fef3c7';
        document.getElementById('cartHeaderBadge').style.color = '#92400e';
    } else {
        const chip = document.getElementById('chipTable_' + tableId);
        if (chip) chip.classList.add('active');
        document.getElementById('selectedLocationText').textContent = '🍽 ' + tableName;
        document.getElementById('selectedLocationText').style.background = '#e0f2fe';
        document.getElementById('selectedLocationText').style.color = '#0369a1';
        document.getElementById('cartHeaderBadge').textContent = '🍽 ' + tableName;
        document.getElementById('cartHeaderBadge').style.background = '#e0f2fe';
        document.getElementById('cartHeaderBadge').style.color = '#0369a1';
    }
}

// 3. Lọc danh mục & Tìm kiếm
function filterCategory(catId) {
    document.querySelectorAll('.filters .filter-chip').forEach(c => c.classList.remove('active'));
    const chip = document.getElementById('catChip_' + catId);
    if (chip) chip.classList.add('active');

    document.querySelectorAll('.pos-card-product').forEach(card => {
        const cId = card.getAttribute('data-cat');
        if (catId === 'all' || cId == catId) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

function handleSearch() {
    const q = document.getElementById('posSearchInput').value.trim().toLowerCase();
    document.querySelectorAll('.pos-card-product').forEach(card => {
        const name = card.getAttribute('data-name');
        if (!q || name.includes(q)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

function clearSearch() {
    const input = document.getElementById('posSearchInput');
    if (input) {
        input.value = '';
        handleSearch();
    }
}

// 4. Click món: Thêm nhanh vs Mở tùy chỉnh
function handleProductClick(productId) {
    const prod = posProducts.find(p => p.id === productId);
    if (!prod) return;

    const optGroups = prod.option_groups || prod.optionGroups || [];
    if ((prod.variants && prod.variants.length > 1) || optGroups.length > 0) {
        openCustomModal(prod);
    } else {
        addSimpleProduct(prod);
    }
}

function quickAddToCart(e, productId) {
    if (e && e.stopPropagation) {
        e.stopPropagation();
    }
    const prod = posProducts.find(p => p.id === productId);
    if (prod) {
        addSimpleProduct(prod);
    }
}

function addSimpleProduct(prod) {
    const v = prod.variants && prod.variants.length > 0 ? prod.variants[0] : null;
    const vId = v ? v.id : null;
    const vName = v ? v.name : 'Mặc định';
    const vExtra = v ? parseFloat(v.extra_price) : 0;
    const unitPrice = parseFloat(prod.base_price) + vExtra;

    const existing = cart.find(it => it.product_id === prod.id && it.variant_id === vId && it.options.length === 0 && !it.note);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({
            product_id: prod.id,
            product_name: prod.name,
            variant_id: vId,
            variant_name: vName,
            unit_price: unitPrice,
            options: [],
            option_names: [],
            options_total: 0,
            quantity: 1,
            note: ''
        });
    }
    renderCartUI();
}

// 5. Mở Popup tùy chọn món (Size, Đường, Đá, Topping)
function openCustomModal(prod) {
    customProduct = prod;
    customQuantity = 1;

    document.getElementById('modalProdName').textContent = prod.name;
    document.getElementById('modalProdCategory').textContent = prod.category ? prod.category.name : 'Đồ uống';
    document.getElementById('modalQtyDisplay').textContent = '1';
    document.getElementById('modalItemNote').value = '';

    const variantBox = document.getElementById('modalVariantContainer');
    variantBox.innerHTML = '';
    if (prod.variants && prod.variants.length > 0) {
        customVariant = prod.variants[0];
        prod.variants.forEach((v, idx) => {
            const totalItemPrice = parseFloat(prod.base_price) + parseFloat(v.extra_price);
            const label = document.createElement('label');
            label.style.display = 'flex';
            label.style.justifyContent = 'space-between';
            label.style.alignItems = 'center';
            label.style.padding = '10px 14px';
            label.style.border = '1px solid ' + (idx === 0 ? '#3b82f6' : '#e2e8f0');
            label.style.borderRadius = '10px';
            label.style.cursor = 'pointer';
            label.style.background = idx === 0 ? '#eff6ff' : '#fff';

            label.innerHTML = `
                <div style="display:flex; align-items:center; gap:8px;">
                    <input type="radio" name="modal_variant" value="${v.id}" ${idx === 0 ? 'checked' : ''} onchange="selectModalVariant(${v.id}, this)">
                    <strong style="font-size:13px; color:#1e293b;">${escapeHtml(v.name)}</strong>
                </div>
                <span style="font-size:13px; font-weight:700; color:var(--coffee);">${formatMoney(totalItemPrice)}</span>
            `;
            variantBox.appendChild(label);
        });
    }

    const optBox = document.getElementById('modalOptionContainer');
    optBox.innerHTML = '';
    const groups = prod.option_groups || prod.optionGroups || [];
    if (groups.length > 0) {
        groups.forEach(grp => {
            const grpDiv = document.createElement('div');
            grpDiv.style.marginBottom = '14px';
            grpDiv.innerHTML = `
                <label style="font-size:12px; font-weight:700; color:#475569; display:block; margin-bottom:6px;">
                    ${escapeHtml(grp.name)}:
                </label>
                <div style="display:flex; gap:8px; flex-wrap:wrap;" id="modal_grp_${grp.id}"></div>
            `;
            optBox.appendChild(grpDiv);

            const grpContent = grpDiv.querySelector(`#modal_grp_${grp.id}`);
            const isSingle = grp.selection_type === 'single';

            const values = grp.values || [];
            values.forEach(val => {
                const pill = document.createElement('label');
                pill.style.display = 'inline-flex';
                pill.style.alignItems = 'center';
                pill.style.gap = '6px';
                pill.style.padding = '6px 12px';
                pill.style.borderRadius = '20px';
                pill.style.border = '1px solid #cbd5e1';
                pill.style.fontSize = '12px';
                pill.style.cursor = 'pointer';
                pill.style.background = '#fff';

                const inputType = isSingle ? 'radio' : 'checkbox';
                const inputName = isSingle ? `opt_grp_${grp.id}` : `opt_grp_${grp.id}[]`;

                pill.innerHTML = `
                    <input type="${inputType}" name="${inputName}" value="${val.id}" data-price="${val.extra_price}" data-name="${escapeHtml(val.name)}" onchange="recalculateModalTotal()">
                    <span>${escapeHtml(val.name)}${parseFloat(val.extra_price) > 0 ? ' (+' + formatMoney(val.extra_price) + ')' : ''}</span>
                `;
                grpContent.appendChild(pill);
            });
        });
    }

    recalculateModalTotal();
    openModal('modalCustomize');
}

function selectModalVariant(vId, elem) {
    if (!customProduct) return;
    customVariant = customProduct.variants.find(v => v.id === vId);
    document.querySelectorAll('#modalVariantContainer label').forEach(l => {
        l.style.background = '#fff';
        l.style.borderColor = '#e2e8f0';
    });
    elem.closest('label').style.background = '#eff6ff';
    elem.closest('label').style.borderColor = '#3b82f6';
    recalculateModalTotal();
}

function adjustModalQty(delta) {
    customQuantity = Math.max(1, customQuantity + delta);
    document.getElementById('modalQtyDisplay').textContent = customQuantity;
    recalculateModalTotal();
}

function recalculateModalTotal() {
    if (!customProduct) return;
    let unit = parseFloat(customProduct.base_price) + (customVariant ? parseFloat(customVariant.extra_price) : 0);
    let optionsTotal = 0;

    document.querySelectorAll('#modalOptionContainer input:checked').forEach(inp => {
        optionsTotal += parseFloat(inp.getAttribute('data-price') || 0);
    });

    const total = (unit + optionsTotal) * customQuantity;
    document.getElementById('modalPricePreview').textContent = formatMoney(total);
}

function addCustomItemToCart() {
    if (!customProduct) return;
    let unitPrice = parseFloat(customProduct.base_price) + (customVariant ? parseFloat(customVariant.extra_price) : 0);
    let options = [];
    let optionNames = [];
    let optionsTotal = 0;

    document.querySelectorAll('#modalOptionContainer input:checked').forEach(inp => {
        options.push(parseInt(inp.value));
        optionNames.push(inp.getAttribute('data-name'));
        optionsTotal += parseFloat(inp.getAttribute('data-price') || 0);
    });

    for (const group of (customProduct.optionGroups || customProduct.option_groups || [])) {
        const selected = document.querySelectorAll('#modal_grp_' + group.id + ' input:checked').length;
        const min = Math.max(Number(group.min_select || 0), Number(group.is_required || 0));
        const max = group.selection_type === 'single' ? 1 : Number(group.max_select ?? 999);
        if (selected < min || selected > max) { alert('Số tùy chọn không hợp lệ: ' + group.name); return; }
    }
    const note = document.getElementById('modalItemNote').value.trim();

    cart.push({
        product_id: customProduct.id,
        product_name: customProduct.name,
        variant_id: customVariant ? customVariant.id : null,
        variant_name: customVariant ? customVariant.name : 'Mặc định',
        unit_price: unitPrice,
        options: options,
        option_names: optionNames,
        options_total: optionsTotal,
        quantity: customQuantity,
        note: note
    });

    closeModal('modalCustomize');
    renderCartUI();
}
async function refreshPromotionQuote() {

    const version = ++quoteVersion;

    cartQuote = null;

    const subtotal = document.getElementById('cartSubtotal');
    const discount = document.getElementById('cartDiscount');
    const total = document.getElementById('cartTotalAmount');
    const promotionName = document.getElementById('cartPromotionName');

    const payBtn = document.getElementById('btnPayNow');
    const saveBtn = document.getElementById('btnSendBarista');

    payBtn.disabled = true;
    saveBtn.disabled = true;

    if (cart.length === 0) {

        subtotal.textContent = '0 đ';
        discount.textContent = '0 đ';
        total.textContent = '0 đ';
        promotionName.textContent = '';

        return;
    }

    subtotal.textContent = 'Đang tính...';
    discount.textContent = '—';
    total.textContent = '—';
    promotionName.textContent = '';

    try {

        const response = await fetch(window.posQuoteUrl, {
            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            },

            body: JSON.stringify({
                order_id: window.posEditing?.id ?? null,

                items: cart.map(item => ({
                    variant_id: item.variant_id,
                    quantity: item.quantity,
                    options: item.options || []
                }))
            })
        });

        const result = await response.json();

        // Không sử dụng kết quả của giỏ hàng cũ.
        if (version !== quoteVersion) return;

        if (!response.ok) {
            throw new Error(
                result.message || 'Không thể tính khuyến mãi.'
            );
        }

        cartQuote = result;

        subtotal.textContent = formatMoney(result.subtotal);

        discount.textContent =
            Number(result.discount_amount) > 0
                ? '-' + formatMoney(result.discount_amount)
                : formatMoney(0);

        total.textContent = formatMoney(result.total_amount);

        promotionName.textContent = result.promotion_name
            ? '✓ Tự động áp dụng: ' + result.promotion_name
            : '';

        if (window.posEditing) {
            promotionName.textContent +=
                ' · Tổng tiền bao gồm món đã lưu';
        }

        payBtn.disabled = Boolean(window.posEditing);
        saveBtn.disabled = false;

    } catch (error) {

        if (version !== quoteVersion) return;

        promotionName.textContent = error.message;
        total.textContent = '—';

    }
}
// 6. Cập nhật giao diện Giỏ hàng
function renderCartUI() {
    const list = document.getElementById('posCartItemList');
    const qtyElem = document.getElementById('cartTotalQty');
    const amountElem = document.getElementById('cartTotalAmount');

    if (!list) return;

    if (cart.length === 0) {
        list.innerHTML = `
            <div style="text-align: center; padding: 40px 10px; color: #94a3b8;">
                <span style="font-size: 32px; display: block; margin-bottom: 6px;">☕</span>
                <p style="margin: 0; font-size: 13px;">Chưa có món nào trong đơn.</p>
                <small>Chọn món hoặc bấm "＋ Thêm" ở bên trái</small>
            </div>
        `;
        if (qtyElem) qtyElem.textContent = '0 món';
        if (amountElem) amountElem.textContent = '0 đ';

refreshPromotionQuote();

return;
    }

    list.innerHTML = '';
    let totalQty = 0;
    let totalAmount = 0;

    cart.forEach((item, index) => {
        const lineTotal = (item.unit_price + item.options_total) * item.quantity;
        totalQty += item.quantity;
        totalAmount += lineTotal;

        const itemElem = document.createElement('div');
        itemElem.style.display = 'flex';
        itemElem.style.justifyContent = 'space-between';
        itemElem.style.alignItems = 'flex-start';
        itemElem.style.padding = '9px 0';
        itemElem.style.borderBottom = '1px dashed #e2e8f0';

        itemElem.innerHTML = `
            <div style="flex: 1; padding-right: 8px;">
                <div style="font-size: 13px; font-weight: 800; color: #0f172a;">
                    ${escapeHtml(item.product_name)}
                    <span style="color: var(--coffee); font-weight: 700;">(${escapeHtml(item.variant_name)})</span>
                </div>
                ${item.option_names.length > 0 ? `
                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                        ↳ ${escapeHtml(item.option_names.join(', '))}
                    </div>
                ` : ''}
                ${item.note ? `
                    <div style="font-size: 11px; color: #b45309; background: #fffbeb; padding: 1px 6px; border-radius: 4px; display: inline-block; margin-top: 2px;">
                        ★ ${escapeHtml(item.note)}
                    </div>
                ` : ''}
                <div style="font-size: 12px; font-weight: 700; color: #475569; margin-top: 3px;">
                    ${formatMoney(item.unit_price + item.options_total)}
                </div>
            </div>

            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
                <div style="display: flex; align-items: center; gap: 4px;">
                    <button type="button" style="width: 24px; height: 24px; padding: 0; background: #f1f5f9; border: none; border-radius: 4px; font-weight: 800; cursor: pointer;" onclick="changeCartQty(${index}, -1)">−</button>
                    <span style="font-weight: 800; font-size: 13px; min-width: 18px; text-align: center;">${item.quantity}</span>
                    <button type="button" style="width: 24px; height: 24px; padding: 0; background: #f1f5f9; border: none; border-radius: 4px; font-weight: 800; cursor: pointer;" onclick="changeCartQty(${index}, 1)">＋</button>
                    <button type="button" style="width: 24px; height: 24px; padding: 0; background: #fee2e2; color: #dc2626; border: none; border-radius: 4px; font-size: 12px; margin-left: 4px; cursor: pointer;" onclick="removeCartItem(${index})" title="Xóa món">✕</button>
                </div>
                <strong style="font-size: 13px; color: #0f172a;">${formatMoney(lineTotal)}</strong>
            </div>
        `;
        list.appendChild(itemElem);
    });

     if (qtyElem) {
    qtyElem.textContent = totalQty + ' món';
}

refreshPromotionQuote();
}

function changeCartQty(index, delta) {
    if (!cart[index]) return;
    cart[index].quantity += delta;
    if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
    }
    renderCartUI();
}

function removeCartItem(index) {
    cart.splice(index, 1);
    renderCartUI();
}

function clearCart() {
    if (cart.length > 0 && confirm('Bạn có chắc chắn muốn xóa toàn bộ giỏ hàng?')) {
        cart = [];
        renderCartUI();
    }
}

function getCartTotal() {

    return Number(cartQuote?.total_amount ?? 0);

}

// 7. Mở Modal Thanh toán tại POS
let posQrEnabled = false;

async function syncPaymentSettings() {

    const qrButton = document.getElementById('tabPayQR');

    posQrEnabled = false;
    qrButton.style.display = 'none';

    switchPayTab('cash');

    try {

        const response = await fetch(
            window.posPaymentSettingsUrl,
            {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            }
        );

        if (!response.ok) {
            throw new Error('Không tải được cấu hình thanh toán.');
        }

        const data = await response.json();

        posQrEnabled = data.qr_enabled === true;

    } catch (error) {

        posQrEnabled = false;

        console.warn(error.message);

    }

    qrButton.style.display = posQrEnabled
        ? 'block'
        : 'none';
}
function openPaymentModal() {
    if (!cartQuote) {
    alert('Chưa tính được tổng thanh toán. Vui lòng thử lại.');
    return;
}
    if (cart.length === 0) {
        alert('Vui lòng chọn ít nhất 01 món vào giỏ hàng trước khi thanh toán.');
        return;
    }

    const total = getCartTotal();
    document.getElementById('payModalAmount').textContent = formatMoney(total);
    document.getElementById('posCashInput').value = total;

    const denomWrapper = document.getElementById('posDenomWrapper');
    denomWrapper.innerHTML = '';
    const exactBtn = document.createElement('button');
    exactBtn.type = 'button';
    exactBtn.className = 'btn small light';
    exactBtn.textContent = 'Đúng số tiền (' + formatMoney(total) + ')';
    exactBtn.onclick = () => { document.getElementById('posCashInput').value = total; calculateChange(); };
    denomWrapper.appendChild(exactBtn);

    [50000, 100000, 200000, 500000].forEach(d => {
        if (d >= total) {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'btn small secondary';
            b.textContent = formatMoney(d);
            b.onclick = () => { document.getElementById('posCashInput').value = d; calculateChange(); };
            denomWrapper.appendChild(b);
        }
    });

    calculateChange();
switchPayTab('cash');
openModal('modalPayment');
syncPaymentSettings();
}

function switchPayTab(method) {
    if (method === 'vietqr' && !posQrEnabled) {
    method = 'cash';
}
    const btnCash = document.getElementById('tabPayCash');
    const btnQR = document.getElementById('tabPayQR');
    const boxCash = document.getElementById('payContentCash');
    const boxQR = document.getElementById('payContentQR');

    if (method === 'cash') {
        btnCash.classList.add('active');
        btnQR.classList.remove('active');
        boxCash.style.display = 'block';
        boxQR.style.display = 'none';
    } else {
        btnQR.classList.add('active');
        btnCash.classList.remove('active');
        boxCash.style.display = 'none';
        boxQR.style.display = 'block';
    }
}

function calculateChange() {
    const total = getCartTotal();
    const cash = parseFloat(document.getElementById('posCashInput').value) || 0;
    const change = Math.max(0, cash - total);
    document.getElementById('posChangeText').textContent = formatMoney(change);

    const btn = document.getElementById('btnConfirmPayCash');
    if (cash < total) {
        btn.disabled = true;
        btn.style.opacity = '0.5';
        btn.textContent = '⚠ Khách đưa chưa đủ tiền';
    } else {
        btn.disabled = false;
        btn.style.opacity = '1';
        btn.textContent = '✓ Xác nhận đã thu tiền & In hóa đơn';
    }
}

// 8. GỬI ĐƠN HÀNG LÊN MÁY CHỦ (AJAX FETCH)
let submitting = false;
let checkoutKey = (globalThis.crypto?.randomUUID?.() ?? 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g,c=>{const r=Math.random()*16|0;return(c==='x'?r:(r&3|8)).toString(16)}));
async function submitOrder(action, payMethod = null) {
    if (!cartQuote) {
    alert('Chưa tính được tổng thanh toán. Vui lòng thử lại.');
    return;
}
    if (submitting) return;
    if (cart.length === 0) {
        alert('Giỏ hàng đang trống!');
        return;
    }

    const totalAmount = getCartTotal();
    let cashReceived = totalAmount;

    if (window.posEditing) { action = 'send_barista'; payMethod = null; }
    if (action === 'pay_now' && payMethod === 'cash') {
        cashReceived = Number(document.getElementById('posCashInput').value);
        if (cashReceived < totalAmount) {
            alert('Số tiền khách đưa không đủ.');
            return;
        }
    }

    const payload = {
        expected_total: getCartTotal(),
        checkout_key: checkoutKey,
        order_id: window.posEditing?.id ?? null,
        order_type: currentTableId ? 'dine_in' : 'takeaway',
        table_id: currentTableId,
        action: action,
        payment_method: payMethod,
        cash_received: cashReceived,
        order_note: document.getElementById('posOrderNote').value.trim(),
        items: cart.map(it => ({
            variant_id: it.variant_id,
            quantity: it.quantity,
            options: it.options,
            note: it.note
        }))
    };

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    submitting = true;
    try {
        if (action === 'send_barista') {
            document.getElementById('btnSendBarista').disabled = true;
            document.getElementById('btnSendBarista').textContent = 'Đang gửi...';
        }

        const response = await fetch(posStoreUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!data.success) {
            alert(data.message || 'Lỗi khi tạo đơn.');
            return;
        }

        if (data.payment_url) { window.location.assign(data.payment_url); return; }
        if (action === 'pay_now') {
            closeModal('modalPayment');
            checkoutKey = (globalThis.crypto?.randomUUID?.() ?? 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g,c=>{const r=Math.random()*16|0;return(c==='x'?r:(r&3|8)).toString(16)}));
            showReceiptModal(data.order, data.payment);
        } else {
            alert('✓ ' + data.message);
            cart = [];
            renderCartUI();
            document.getElementById('posOrderNote').value = '';
            window.location.reload();
        }

    } catch (err) {
        alert('Lỗi kết nối máy chủ: ' + err.message);
    } finally {
        submitting = false;
        if (action === 'send_barista') {
            document.getElementById('btnSendBarista').disabled = false;
            document.getElementById('btnSendBarista').textContent = '▶ Lưu đơn (Trả sau)';
        }
    }
}

// 9. Hiển thị Hóa đơn & In Bill
function showReceiptModal(order, payment) {
    document.getElementById('billCode').textContent = '#' + order.order_code;
    document.getElementById('billDate').textContent = new Date().toLocaleString('vi-VN');
    document.getElementById('billTarget').textContent = order.table ? 'Bàn ' + order.table.table_number : 'Mang đi';
    document.getElementById('billTotalAmount').textContent = formatMoney(order.total_amount);

    if (payment) {
        document.getElementById('billPayMethod').textContent = payment.method === 'cash' ? 'Tiền mặt' : 'VietQR';
        document.getElementById('billCashGiven').textContent = formatMoney(payment.cash_received);
        document.getElementById('billChange').textContent = formatMoney(payment.change_amount);
    }

    const list = document.getElementById('billItemList');
    list.innerHTML = '';
    if (order.items) {
        order.items.forEach(it => {
            const row = document.createElement('div');
            row.style.display = 'flex';
            row.style.justifyContent = 'space-between';
            row.style.marginBottom = '3px';
            row.innerHTML = `
                <div style="flex:1;">
                    <div>${escapeHtml(it.product_name)} (${escapeHtml(it.variant_name)}) × ${it.quantity}</div>
                    ${it.note ? `<small style="font-size:9px; color:#666;">- ${escapeHtml(it.note)}</small>` : ''}
                </div>
                <span style="font-weight:bold;">${formatMoney(it.line_total)}</span>
            `;
            list.appendChild(row);
        });
    }

    cart = [];
    renderCartUI();
    document.getElementById('posOrderNote').value = '';
    openModal('modalReceipt');
}

function printReceipt() {
    const content = document.getElementById('receiptPrintArea').innerHTML;
    const win = window.open('', '_blank', 'width=400,height=600');
    if (!win) {
        alert('Trình duyệt đã chặn popup in. Vui lòng cho phép mở popup.');
        return;
    }
    win.document.title = 'In Hóa Đơn';
    win.document.body.style.fontFamily = "'Courier New', Courier, monospace";
    win.document.body.style.fontSize = "12px";
    win.document.body.style.margin = "0";
    win.document.body.style.padding = "10px";
    win.document.body.innerHTML = content;
    win.focus();
    setTimeout(function() {
        win.print();
        win.close();
    }, 250);
}

// Tiện ích Modal
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'flex';
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

function formatMoney(amount) {
    return new Intl.NumberFormat('vi-VN').format(Math.round(amount)) + ' đ';
}
