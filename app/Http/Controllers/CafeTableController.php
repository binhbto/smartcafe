<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CafeTableController extends Controller
{
    // Danh sách bàn
    public function index()
    {
        $tables = DB::table('cafe_tables')
            ->select('id', 'table_number', 'status')
            ->orderBy('table_number')
            ->get();

        return response()->json($tables);
    }

    // Thêm bàn
    public function store(Request $request)
    {
        $request->merge([
            'table_number' => strtoupper(trim(
                (string) $request->input('table_number')
            ))
        ]);

        $data = $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Z0-9-]+$/',
                'unique:cafe_tables,table_number'
            ]
        ], $this->messages());

        DB::table('cafe_tables')->insert([
            'table_number' => $data['table_number'],
            'capacity' => 4,
            'status' => 'available',
            'qr_token' => Str::random(48),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Thêm bàn thành công.'
        ], 201);
    }

    // Sửa mã bàn
    public function update(Request $request, int $id)
    {
        abort_unless(
            DB::table('cafe_tables')->where('id', $id)->exists(),
            404
        );

        $request->merge([
            'table_number' => strtoupper(trim(
                (string) $request->input('table_number')
            ))
        ]);

        $data = $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Z0-9-]+$/',
                Rule::unique('cafe_tables', 'table_number')->ignore($id)
            ]
        ], $this->messages());

        DB::table('cafe_tables')
            ->where('id', $id)
            ->update([
                'table_number' => $data['table_number'],
                'updated_at' => now()
            ]);

        return response()->json([
            'message' => 'Cập nhật bàn thành công.'
        ]);
    }

    // Ngừng hoặc mở lại bàn
    public function toggle(int $id)
    {
        return DB::transaction(function () use ($id) {

            $table = DB::table('cafe_tables')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($table, 404);

            if ($table->status !== 'inactive') {

                $hasOrders = DB::table('orders')
                    ->where('table_id', $id)
                    ->whereIn('status', [
                        'pending',
                        'confirmed',
                        'preparing',
                        'ready'
                    ])
                    ->exists();

                if ($hasOrders) {
                    throw ValidationException::withMessages([
                        'table' => 'Bàn đang có đơn hàng chưa hoàn tất.'
                    ]);
                }
            }

            $status = $table->status === 'inactive'
                ? 'available'
                : 'inactive';

            DB::table('cafe_tables')
                ->where('id', $id)
                ->update([
                    'status' => $status,
                    'updated_at' => now()
                ]);

            return response()->json([
                'message' => $status === 'inactive'
                    ? 'Đã ngừng sử dụng bàn.'
                    : 'Đã mở lại bàn.'
            ]);
        });
    }

    // Lấy hoặc tạo QR của bàn
    public function qr(int $id)
    {
        return DB::transaction(function () use ($id) {

            $table = DB::table('cafe_tables')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_unless($table, 404);

            if ($table->status === 'inactive') {
                throw ValidationException::withMessages([
                    'table' => 'Bàn đã ngừng sử dụng.'
                ]);
            }

            $token = $table->qr_token;

            if (!$token) {

                $token = Str::random(48);

                DB::table('cafe_tables')
                    ->where('id', $id)
                    ->update([
                        'qr_token' => $token,
                        'updated_at' => now()
                    ]);
            }

            $url = rtrim(config('app.url'), '/')
                . route('customer.page', [
                    'token' => $token
                ], false);

            return response()->json([
                'table_number' => $table->table_number,
                'url' => $url
            ]);
        });
    }

    private function messages(): array
    {
        return [
            'table_number.required' => 'Vui lòng nhập mã bàn.',
            'table_number.unique' => 'Mã bàn đã tồn tại.',
            'table_number.max' => 'Mã bàn không được vượt quá 30 ký tự.',
            'table_number.regex' => 'Mã bàn chỉ được chứa chữ, số và dấu gạch ngang.'
        ];
    }
}
