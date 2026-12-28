<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** أساس مشترك لكيانات البيانات الأساسية: حذف منطقي + قيم الحالة المعتمدة. */
abstract class MasterModel extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'available'      => 'متاح',
        'maintenance'    => 'تحت الصيانة',
        'out_of_service' => 'خارج الخدمة',
    ];

    /** العمود الفريد بين السجلات غير المحذوفة */
    public const UNIQUE = 'code';
}
