<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const ADMIN = 'admin';
    public const COORDINATOR = 'coordinator';
    public const CHECKIN = 'checkin';
    public const GATE = 'gate';
    public const HR = 'hr';

    /** الأدوار الخمسة المعتمدة واسمها المعروض بالعربية */
    public const LABELS = [
        self::ADMIN       => 'مدير النظام',
        self::COORDINATOR => 'منسق العمليات',
        self::CHECKIN     => 'موظف Check-in',
        self::GATE        => 'موظف البوابة',
        self::HR          => 'مدير الموارد البشرية',
    ];

    protected $fillable = ['name', 'display_name', 'description'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
