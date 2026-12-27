<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('smartcafe:setup-admin', function (): int {
    $admins = \Illuminate\Support\Facades\DB::table('users as u')
        ->join('user_roles as ur','ur.user_id','=','u.id')
        ->join('roles as r','r.id','=','ur.role_id')
        ->where('r.name','admin')->where('u.status','active')->distinct()
        ->get(['u.id','u.name','u.email']);
    if ($admins->count() !== 1) {
        $this->error('Phải có đúng một tài khoản Admin đang hoạt động.');
        return 1;
    }
    $admin = $admins->first();
    $name = trim((string)$this->ask('Tên của Admin', $admin->name));
    $email = trim((string)$this->ask('Email đăng nhập mới', $admin->email));
    $password = (string)$this->secret('Mật khẩu mới (12-72 byte)');
    $confirmation = (string)$this->secret('Nhập lại mật khẩu');
    if (!$name || strlen($name)>255 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>255 ||
        strlen($password)<12 || strlen($password)>72 || !hash_equals($password,$confirmation)) {
        $this->error('Thông tin không hợp lệ hoặc mật khẩu không khớp.');
        return 1;
    }
    if (\Illuminate\Support\Facades\DB::table('users')->where('email',$email)->where('id','!=',$admin->id)->exists()) {
        $this->error('Email đã được sử dụng.');
        return 1;
    }
    \Illuminate\Support\Facades\DB::table('users')->where('id',$admin->id)->update([
        'name'=>$name,'email'=>$email,'password'=>\Illuminate\Support\Facades\Hash::make($password),
        'remember_token'=>null,'updated_at'=>now(),
    ]);
    $this->info('Đã cập nhật Admin. Đăng nhập bằng email và mật khẩu vừa nhập.');
    return 0;
})->purpose('Đặt thông tin đăng nhập cho tài khoản Admin duy nhất');

Artisan::command('smartcafe:reset-staff-password {id}', function (): int {
    $id = (int)$this->argument('id');
    $user = \App\Models\User::find($id);
    if (!$user || $user->status !== 'active' || $user->hasRole('admin') || (!$user->hasRole('cashier') && !$user->hasRole('barista'))) {
        $this->error('Chỉ đặt lại mật khẩu tài khoản nhân viên đang hoạt động.');
        return 1;
    }
    $password = (string)$this->secret('Mật khẩu mới (12-72 byte)');
    if (strlen($password)<12 || strlen($password)>72 || !hash_equals($password,(string)$this->secret('Nhập lại mật khẩu'))) {
        $this->error('Mật khẩu không hợp lệ hoặc không khớp.');
        return 1;
    }
    \Illuminate\Support\Facades\DB::table('users')->where('id',$id)->update([
        'password'=>\Illuminate\Support\Facades\Hash::make($password),'remember_token'=>null,'updated_at'=>now(),
    ]);
    $this->info('Đã cập nhật mật khẩu nhân viên.');
    return 0;
})->purpose('Đặt lại mật khẩu thu ngân hoặc pha chế từ terminal');
