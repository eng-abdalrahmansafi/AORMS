<?php

namespace App\Exceptions;

use RuntimeException;

/** استثناء قواعد العمل (مثل: منع تعديل الحساب الذاتي). رسالته آمنة للعرض للمستخدم. */
class BusinessRuleException extends RuntimeException
{
}
