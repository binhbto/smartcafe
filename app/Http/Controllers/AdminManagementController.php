<?php

namespace App\Http\Controllers;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Services\VietQrSettings;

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
public function paymentSettings()
{
    return response()->json([

        'settings' => VietQrSettings::all(),

        'active' => VietQrSettings::get(),

        'qr_enabled' => VietQrSettings::isEnabled()

    ]);
}
public function savePaymentSettings(Request $request)
{
    $banks = config('vietqr.banks', []);

    $data = $request->validate([

        'id' => [
            'nullable',
            'integer',
            Rule::exists('payment_settings', 'id')
                ->whereNull('archived_at')
        ],

        'bank_bin' => [
            'required',
            'string',
            Rule::in(array_map('strval', array_keys($banks)))
        ],

        'account_number' => [
            'required',
            'string',
            'regex:/^[0-9]{4,30}$/'
        ],

        'account_name' => [
            'required',
            'string',
            'max:150'
        ],

        'current_password' => [
            'required',
            'current_password'
        ],

    ], [

        'bank_bin.required' =>
            'Vui lòng chọn ngân hàng.',

        'bank_bin.in' =>
            'Ngân hàng không hợp lệ.',

        'account_number.required' =>
            'Vui lòng nhập số tài khoản.',

        'account_number.regex' =>
            'Số tài khoản không hợp lệ.',

        'account_name.required' =>
            'Vui lòng nhập tên chủ tài khoản.',

        'current_password.required' =>
            'Vui lòng nhập mật khẩu Admin.',

        'current_password.current_password' =>
            'Mật khẩu Admin không chính xác.',

    ]);

    $id = $data['id'] ?? null;

    $savedId = DB::transaction(function () use (
        $request,
        $data,
        $banks,
        $id
    ) {

        DB::table('users')
            ->where('id', $request->user()->id)
            ->lockForUpdate()
            ->first();

        // Kiểm tra trùng tài khoản trong cùng ngân hàng
        $duplicate = DB::table('payment_settings')
            ->where('bank_bin', $data['bank_bin'])
            ->where('account_number', $data['account_number'])
            ->whereNull('archived_at')
            ->when($id, function ($query) use ($id) {
                $query->where('id', '!=', $id);
            })
            ->exists();

        if ($duplicate) {

            throw ValidationException::withMessages([
                'account_number' =>
                    'Tài khoản ngân hàng này đã tồn tại.'
            ]);

        }

        $payload = [

            'bank_name' => $banks[$data['bank_bin']],

            'bank_bin' => $data['bank_bin'],

            'account_number' => $data['account_number'],

            'account_name' =>
                mb_strtoupper($data['account_name']),

            'updated_at' => now(),

        ];

        if ($id) {

            $setting = DB::table('payment_settings')
                ->where('id', $id)
                ->whereNull('archived_at')
                ->lockForUpdate()
                ->first();

            abort_unless($setting, 404);

            DB::table('payment_settings')
                ->where('id', $id)
                ->update($payload);

        } else {

            $payload['qr_enabled'] = 0;

            $payload['created_at'] = now();

            $id = DB::table('payment_settings')
                ->insertGetId($payload);

        }

        DB::table('audit_logs')->insert([

            'user_id' => $request->user()->id,

            'action' => 'save_payment_settings',

            'entity_type' => 'payment_settings',

            'entity_id' => $id,

            'ip_address' => $request->ip(),

            'created_at' => now(),

        ]);

        return $id;

    }, 3);

    return response()->json([

        'message' => 'Đã lưu tài khoản ngân hàng.',

        'id' => $savedId

    ]);
}
public function togglePaymentSettings(
    Request $request,
    int $id
)
{
    $data = $request->validate([

        'qr_enabled' => [
            'required',
            'boolean'
        ],

        'current_password' => [
            'required',
            'current_password'
        ],

    ], [

        'current_password.required' =>
            'Vui lòng nhập mật khẩu Admin.',

        'current_password.current_password' =>
            'Mật khẩu Admin không chính xác.',

    ]);

    DB::transaction(function () use ($request, $data, $id) {

        DB::table('users')
            ->where('id', $request->user()->id)
            ->lockForUpdate()
            ->first();

        $setting = DB::table('payment_settings')
            ->where('id', $id)
            ->whereNull('archived_at')
            ->lockForUpdate()
            ->first();

        abort_unless($setting, 404);

        if ($data['qr_enabled']) {

            // Kiểm tra cấu hình trước khi bật
            if (
                !isset(config('vietqr.banks')[$setting->bank_bin])
                || !preg_match('/^[0-9]{4,30}$/', $setting->account_number)
                || trim($setting->account_name) === ''
            ) {
                throw ValidationException::withMessages([
                    'qr_enabled' =>
                        'Thông tin tài khoản ngân hàng chưa hợp lệ.'
                ]);
            }

            // Tắt tất cả cấu hình đang sử dụng
            DB::table('payment_settings')
                ->where('qr_enabled', 1)
                ->update([
                    'qr_enabled' => 0,
                    'updated_at' => now()
                ]);

            // Bật cấu hình được chọn
            DB::table('payment_settings')
                ->where('id', $id)
                ->update([
                    'qr_enabled' => 1,
                    'updated_at' => now()
                ]);

        } else {

            // Chỉ tắt cấu hình được chọn
            DB::table('payment_settings')
                ->where('id', $id)
                ->update([
                    'qr_enabled' => 0,
                    'updated_at' => now()
                ]);

        }

        DB::table('audit_logs')->insert([

            'user_id' => $request->user()->id,

            'action' => $data['qr_enabled']
                ? 'enable_payment_settings'
                : 'disable_payment_settings',

            'entity_type' => 'payment_settings',

            'entity_id' => $id,

            'ip_address' => $request->ip(),

            'created_at' => now(),

        ]);

    }, 3);

    return response()->json([

        'message' => $data['qr_enabled']

            ? 'Đã chuyển tài khoản thanh toán.'

            : 'Đã tắt cấu hình thanh toán.'

    ]);
}
public function deletePaymentSettings(
    Request $request,
    int $id
)
{
    $request->validate([

        'current_password' => [
            'required',
            'current_password'
        ]

    ], [

        'current_password.required' =>
            'Vui lòng nhập mật khẩu Admin.',

        'current_password.current_password' =>
            'Mật khẩu Admin không chính xác.'

    ]);

    DB::transaction(function () use ($request, $id) {

        DB::table('users')
            ->where('id', $request->user()->id)
            ->lockForUpdate()
            ->first();

        $setting = DB::table('payment_settings')
            ->where('id', $id)
            ->whereNull('archived_at')
            ->lockForUpdate()
            ->first();

        abort_unless($setting, 404);

        if ($setting->qr_enabled) {

            throw ValidationException::withMessages([

                'payment' =>
                    'Vui lòng tắt tài khoản trước khi xóa.'

            ]);

        }

        DB::table('payment_settings')
            ->where('id', $id)
            ->update([

                'archived_at' => now(),

                'updated_at' => now()

            ]);

        DB::table('audit_logs')->insert([

            'user_id' => $request->user()->id,

            'action' => 'archive_payment_settings',

            'entity_type' => 'payment_settings',

            'entity_id' => $id,

            'ip_address' => $request->ip(),

            'created_at' => now(),

        ]);

    }, 3);

    return response()->json([

        'message' => 'Đã xóa cấu hình khỏi danh sách.'

    ]);
}
}
