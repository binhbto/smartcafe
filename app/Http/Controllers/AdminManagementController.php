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
    public function staffAccount(Request $request, int $id)
{
    $data = $request->validate([
        'action' => 'required|in:reset,lock,unlock',
        'current_password' => 'required|current_password',
        'password' => [
            'nullable',
            'required_if:action,reset',
            'string',
            'min:12',
            'max:72',
            'confirmed',
        ],
    ], [
        'current_password.current_password' =>
            'Mật khẩu Admin không chính xác.',

        'password.required_if' =>
            'Vui lòng nhập mật khẩu mới.',

        'password.min' =>
            'Mật khẩu phải có ít nhất 12 ký tự.',

        'password.confirmed' =>
            'Mật khẩu xác nhận không khớp.',
    ]);

    if ($data['action'] === 'reset' &&
        strlen($data['password']) > 72) {

        throw \Illuminate\Validation\ValidationException::withMessages([
            'password' => 'Mật khẩu không được vượt quá 72 byte.',
        ]);
    }

    DB::transaction(function () use ($request, $data, $id) {

        $user = DB::table('users')
            ->where('id', $id)
            ->lockForUpdate()
            ->first();

        abort_unless($user, 404);

        $roles = DB::table('user_roles as ur')
            ->join('roles as r', 'r.id', '=', 'ur.role_id')
            ->where('ur.user_id', $id)
            ->pluck('r.name');

        // Không cho phép thao tác lên Admin.
        abort_if(
            $roles->isEmpty() ||
            $roles->diff(['cashier', 'barista'])->isNotEmpty(),
            403
        );

        // Không mở lại hồ sơ nhân viên đã nghỉ việc.
        abort_if($user->status === 'inactive', 422,
            'Nhân viên đã ngừng hoạt động.'
        );

        $update = [
            'remember_token' => null,
            'updated_at' => now(),
        ];

        if ($data['action'] === 'reset') {

            $update['password'] =
                Hash::make($data['password']);

        } elseif ($data['action'] === 'lock') {

            $update['status'] = 'locked';

        } elseif ($data['action'] === 'unlock') {

            $update['status'] = 'active';
        }

        DB::table('users')
            ->where('id', $id)
            ->update($update);

        DB::table('audit_logs')->insert([
            'user_id' => $request->user()->id,
            'action' => 'staff_account_' . $data['action'],
            'entity_type' => 'user',
            'entity_id' => $id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);
    });

    return response()->json([
        'message' => 'Cập nhật tài khoản thành công.',
    ]);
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
