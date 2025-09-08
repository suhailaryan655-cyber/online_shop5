<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Vendor as BaseVendor; // استخدام الاسم المستعار للتفريق

class VendorSession extends Model
{
    // Fillable attributes
    protected $fillable = ['vendor_id', 'session_data'];

    // تعيين العلاقة مع النموذج الأساسي
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(BaseVendor::class); // استخدم الاسم المستعار هنا
    }
}
