<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminManagementController extends Controller
{
    public function index(): View
    {
        $admins = DB::table('users as u')->join('user_roles as ur','ur.user_id','=','u.id')
            ->join('roles as r','r.id','=','ur.role_id')->where('r.name','admin')
            ->get(['u.id','u.name','u.email','u.status']);
        $suppliers = DB::table('suppliers')->orderBy('name')->get();
        $supplierItems = DB::table('supplier_ingredients as si')->join('ingredients as i','i.id','=','si.ingredient_id')
            ->get(['si.supplier_id','i.name','i.unit','si.last_unit_cost'])->groupBy('supplier_id');
        $monthly = DB::table('payments')->where('status','completed')->whereNotNull('paid_at')
            ->where('paid_at','>=',now()->startOfMonth()->subMonths(11))
            ->where('paid_at','<=',now())->selectRaw("DATE_FORMAT(paid_at, '%Y-%m') as month, SUM(amount) as revenue, COUNT(DISTINCT order_id) as orders")
            ->groupBy('month')->orderByDesc('month')->get();
        $targets = DB::table('revenue_targets')->orderByDesc('start_date')->orderBy('id')->get();
        return view('admin.management', compact('admins','suppliers','supplierItems','monthly','targets'));
    }

    public function account(Request $request): RedirectResponse
    {
        $id = $request->user()->id;
        $data = $request->validate([
            'id'=>['required','integer'],
            'name'=>['required','string','max:255'],
            'email'=>['required','email','max:255',Rule::unique('users','email')->ignore($id)],
            'password'=>['nullable','string','min:12','max:72'],
            'current_password'=>['required','current_password'],
        ]);
        abort_unless((int)$data['id'] === (int)$id, 403);
        $payload = ['name'=>$data['name'],'email'=>$data['email'],'updated_at'=>now()];
        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
            $payload['remember_token'] = null;
        }
        DB::table('users')->where('id',$id)->update($payload);
        return back()->with('message','Đã lưu tài khoản.');
    }
}
