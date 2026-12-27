<!doctype html>
<html lang="vi">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}"><title>Quản trị hệ thống - SmartCafe</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>input,select{border:1px solid #cbd5e1;border-radius:.5rem;padding:.5rem;max-width:100%} th,td{padding:.65rem;text-align:left;border-bottom:1px solid #e2e8f0}button{background:#4f46e5;color:white;padding:.5rem 1rem;border-radius:.5rem}button:disabled{opacity:.5}</style>
</head>
<body class="bg-slate-100 text-slate-800">
<header class="bg-slate-900 text-white p-5 flex flex-wrap justify-between gap-4"><h1 class="font-bold text-xl">SmartCafe · Quản trị hệ thống</h1><nav class="flex gap-5"><a href="{{ route('admin.dashboard') }}">← Dashboard</a><a href="{{ route('cashier.dashboard') }}">Thu ngân</a><a href="{{ route('barista.dashboard') }}">Pha chế</a><form method="POST" action="{{ route('logout') }}">@csrf<button>Đăng xuất</button></form></nav></header>
<main class="max-w-7xl mx-auto p-4 md:p-8 space-y-6">
@if(session('message'))<p class="bg-emerald-100 p-3 rounded">{{ session('message') }}</p>@endif
@if($errors->any())<ul class="bg-red-100 p-4 rounded">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
<section class="bg-white rounded-xl shadow-sm p-5"><h2 class="font-bold text-lg mb-3">Tài khoản Admin duy nhất</h2>
<p class="text-sm mb-3 text-slate-500">Tài khoản quản trị cũ đã được giữ lại để đối soát nhưng không được đăng nhập. Chỉ tài khoản hiện tại được phép chỉnh sửa.</p>
@foreach($admins as $admin)
@if((int)$admin->id === (int)auth()->id())
<form method="POST" action="{{ route('admin.accounts') }}" class="flex flex-wrap gap-2 py-2 border-t">@csrf
<input type="hidden" name="id" value="{{ $admin->id }}"><input name="name" aria-label="Họ tên" value="{{ $admin->name }}" required><input name="email" type="email" aria-label="Email" value="{{ $admin->email }}" required><input name="current_password" type="password" placeholder="Mật khẩu hiện tại" required><input name="password" type="password" minlength="12" maxlength="72" placeholder="Mật khẩu mới (tùy chọn)"><button>Lưu</button></form>
@endif
@endforeach
<details class="mt-4"><summary class="cursor-pointer text-slate-600">Lịch sử các tài khoản quản trị đã ngừng hoạt động</summary>
<ul class="text-sm mt-2">@foreach($admins as $admin) @if((int)$admin->id !== (int)auth()->id())<li>{{ $admin->name }} · {{ $admin->email }} · {{ $admin->status }}</li>@endif @endforeach</ul></details>
</section>
<section class="bg-white rounded-xl shadow-sm p-5"><h2 class="font-bold text-lg mb-3">Doanh thu 12 tháng gần nhất</h2><div class="overflow-auto"><table class="w-full"><thead><tr><th>Tháng</th><th>Doanh thu thanh toán</th><th>Đơn có thanh toán</th></tr></thead><tbody>@forelse($monthly as $month)<tr><td>{{ $month->month }}</td><td>{{ number_format($month->revenue,0,',','.') }} đ</td><td>{{ $month->orders }}</td></tr>@empty<tr><td colspan="3">Chưa có dữ liệu</td></tr>@endforelse</tbody></table></div></section>
<section class="bg-white rounded-xl shadow-sm p-5"><h2 class="font-bold text-lg mb-3">Chỉ tiêu doanh thu (KPI)</h2><p class="text-sm mb-3 text-slate-500">Xem, tạo hoặc điều chỉnh mục tiêu theo kỳ; các mục tiêu cũ được giữ nguyên để đối soát.</p>
<form id="kpi-form" class="flex flex-wrap gap-2"><input type="hidden" id="kpi-id"><label>Từ ngày <input id="from" type="date" required></label><label>Đến ngày <input id="to" type="date" required></label><label>Mục tiêu (đ) <input id="amount" type="number" min="1" step=".01" required></label><button>Lưu KPI</button><button type="button" onclick="document.getElementById('kpi-form').reset();document.getElementById('kpi-id').value=''">Tạo mới</button></form>
<p id="kpi-message" role="status" class="mt-3"></p>
<div class="overflow-auto max-h-96"><table class="w-full"><thead><tr><th>Kỳ</th><th>Mục tiêu</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>@foreach($targets as $target)<tr><td>{{ $target->start_date }} – {{ $target->end_date }}</td><td>{{ number_format($target->target_amount,0,',','.') }} đ</td><td>{{ $target->status }}</td><td><button type="button" onclick="editKpi({{ $target->id }},'{{ $target->start_date }}','{{ $target->end_date }}',{{ (float)$target->target_amount }})">Sửa</button> <button type="button" onclick="removeKpi({{ $target->id }})">Xóa</button></td></tr>@endforeach</tbody></table></div></section>
<section class="bg-white rounded-xl shadow-sm p-5"><h2 class="font-bold text-lg mb-3">Danh mục nhà cung cấp</h2>
@foreach($suppliers as $supplier)<details class="border-b py-3"><summary class="cursor-pointer font-semibold">{{ $supplier->name }} — {{ $supplier->phone ?? 'Chưa có điện thoại' }}</summary><p class="text-sm text-slate-600">{{ $supplier->address }} · {{ $supplier->email }}</p><table class="w-full"><thead><tr><th>Nguyên liệu</th><th>Đơn vị</th><th>Đơn giá gần nhất</th></tr></thead><tbody>@forelse($supplierItems->get($supplier->id, collect()) as $item)<tr><td>{{ $item->name }}</td><td>{{ $item->unit }}</td><td>{{ number_format($item->last_unit_cost ?? 0,0,',','.') }} đ</td></tr>@empty<tr><td colspan="3">Chưa có nguyên liệu</td></tr>@endforelse</tbody></table></details>@endforeach</section>
</main>
<script>
const $=id=>document.getElementById(id);
function editKpi(id,from,to,amount){$('kpi-id').value=id;$('from').value=from;$('to').value=to;$('amount').value=amount;$('kpi-form').scrollIntoView({behavior:'smooth'});}
async function requestKpi(id,method,body){try{const r=await fetch(@json(url('/admin/kpi'))+(id?'/'+id:''),{method,headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},body:body?JSON.stringify(body):undefined});const data=await r.json();if(!r.ok)throw new Error(Object.values(data.errors||{}).flat().join(' ')||data.message||'Thao tác thất bại');location.reload();}catch(e){$('kpi-message').textContent=e.message;}}
$('kpi-form').addEventListener('submit',e=>{e.preventDefault();const id=$('kpi-id').value;requestKpi(id,id?'PUT':'POST',{start_date:$('from').value,end_date:$('to').value,target_amount:$('amount').value});});
function removeKpi(id){if(confirm('Xóa mục tiêu này?'))requestKpi(id,'DELETE');}
</script>
</body></html>
