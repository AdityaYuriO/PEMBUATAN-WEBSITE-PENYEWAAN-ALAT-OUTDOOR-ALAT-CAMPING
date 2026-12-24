<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use App\Models\Payment;
use App\Models\produkDiskusi;
use App\Models\Komplain;

#[Fillable(['name', 'email', 'no_tel', 'foto', 'role_id', 'status', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public function owner()
    {
        return $this->hasOne(Owner::class);
    }

    public function produkdiskusi() {
        return $this->hasMany(produkDiskusi::class);
    }
    public function operator()
{
    return $this->hasOne(Operator::class, 'user_id');
}


    public function komplain() {
        return $this->hasMany(komplain::class);
        }


    /**
     * Method helper untuk proses pendaftaran akun Customer baru
     */
    public static function daftarCustomer($request)
    {
        // 1. Simpan file foto_diri & foto_identitas ke storage/app/public terlebih dahulu
        $fotoDiri = $request->hasFile('foto_diri')
            ? $request->file('foto_diri')->store('foto_diri', 'public')
            : null;

        $fotoIdentitas = $request->hasFile('foto_identitas')
            ? $request->file('foto_identitas')->store('foto_identitas', 'public')
            : null;

        // 2. Pastikan role customer (id = 1) tersedia agar tidak kena foreign key error
        $roleCustomer = Role::firstOrCreate(
            ['id' => 1],
            ['nama_role' => 'customer']
        );

        // 3. Simpan ke tabel users
        $user = self::create([
            'name'     => $request->nama_lengkap,
            'email'    => $request->email,
            'password' => Hash::make($request->sandi1),
            'no_tel'   => $request->no_tel,
            'foto'     => $fotoDiri,
            'role_id'  => $roleCustomer->id,
            'status'   => 'aktif',
        ]);

        // 4. Simpan ke tabel customers jika model Customer tersedia
        if (class_exists(Customer::class)) {
            $user->customer()->create([
                'alamat'         => $request->alamat ?? '-',
                'foto_identitas' => $fotoIdentitas,
            ]);
        }

        return $user;
    }
}
