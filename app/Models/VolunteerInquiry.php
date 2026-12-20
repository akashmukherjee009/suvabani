<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class VolunteerInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'mobile_no',
        'alt_mobile_no',
        'email',
        'address',
        'pin_code',
        'aadhar_card_path',
        'aadhar_front_path',
        'aadhar_back_path',
        'pan_card_path',
        'image_path',
    ];

    public function profilePhotoDisk(): ?string
    {
        $path = str_replace('\\', '/', (string) $this->image_path);
        if ($path === '' || in_array('..', explode('/', $path), true)) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return $disk;
            }
        }

        return null;
    }
}
