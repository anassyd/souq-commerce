<?php

// Arabic messages for the validation rules the store uses.
return [
    'between' => ['numeric' => 'قيمة :attribute لازم تكون بين :min و :max.'],
    'confirmed' => 'تأكيد :attribute مش مطابق.',
    'email' => ':attribute لازم يكون إيميل صحيح.',
    'in' => ':attribute المختار مش صحيح.',
    'integer' => ':attribute لازم يكون رقم صحيح.',
    'max' => [
        'numeric' => ':attribute لازم ميزيدش عن :max.',
        'string' => ':attribute لازم ميزيدش عن :max حرف.',
    ],
    'min' => [
        'numeric' => ':attribute لازم يكون :min على الأقل.',
        'string' => ':attribute لازم يكون :min حروف على الأقل.',
    ],
    'numeric' => ':attribute لازم يكون رقم.',
    'password' => [
        'letters' => ':attribute لازم يكون فيها حرف واحد على الأقل.',
        'numbers' => ':attribute لازم يكون فيها رقم واحد على الأقل.',
        'mixed' => ':attribute لازم يكون فيها حروف كبيرة وصغيرة.',
        'symbols' => ':attribute لازم يكون فيها رمز واحد على الأقل.',
        'uncompromised' => ':attribute دي ظهرت في تسريب بيانات قبل كده، اختار واحدة تانية.',
    ],
    'regex' => 'صيغة :attribute مش صحيحة.',
    'required' => ':attribute مطلوب.',
    'string' => ':attribute لازم يكون نص.',
    'unique' => ':attribute ده مستخدم قبل كده.',

    'attributes' => [
        'name' => 'الاسم',
        'email' => 'الإيميل',
        'phone' => 'رقم الموبايل',
        'password' => 'كلمة السر',
        'customer_name' => 'الاسم',
        'customer_phone' => 'رقم الموبايل',
        'customer_email' => 'الإيميل',
        'region' => 'المنطقة',
        'city' => 'المدينة',
        'address' => 'العنوان',
        'notes' => 'الملاحظات',
        'payment_method' => 'طريقة الدفع',
        'quantity' => 'الكمية',
        'rating' => 'التقييم',
        'comment' => 'التعليق',
        'min' => 'أقل سعر',
        'max' => 'أعلى سعر',
    ],
];
