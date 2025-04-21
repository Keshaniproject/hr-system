<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'type',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',

    ];



    public function generateOtp()
    {
        $otp = rand(100000, 999999);
        $this->two_factor_otp = bcrypt($otp);
        // $this->two_factor_expires_at = now()->addMinutes(5);
        $this->save();

        return $otp;
    }


    public function verifyOtp($otp)
    {
        $isValid = Hash::check($otp, $this->two_factor_otp);

        if ($isValid) {
            $this->two_factor_otp = null;
            // $this->two_factor_expires_at = null;
            $this->save();
        }

        return $isValid;
    }
}