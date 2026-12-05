<?php

return [

    'between' => [
        'numeric' => 'يجب أن تكون قيمة :attribute بين :min و :max.',
        'string' => 'يجب أن يكون طول :attribute بين :min و :max حرفاً.',
        'array' => 'يجب أن يحتوي حقل :attribute على عدد عناصر بين :min و :max.',
    ],


    'required' => 'حقل :attribute مطلوب.',

    'string' => 'يجب أن يكون حقل :attribute نصاً.',

    'integer' => 'يجب أن يكون حقل :attribute عدداً صحيحاً.',

    'numeric' => 'يجب أن يكون حقل :attribute رقماً.',

    'email' => 'يجب إدخال بريد إلكتروني صحيح.',

    'unique' => 'قيمة :attribute مستخدمة مسبقاً.',

    'confirmed' => 'تأكيد :attribute غير مطابق.',

    'current_password' => 'كلمة المرور الحالية غير صحيحة.',

    'exists' => 'قيمة :attribute المحددة غير موجودة.',

    'array' => 'يجب أن يكون حقل :attribute مصفوفة.',

    'in' => 'قيمة :attribute المحددة غير صالحة.',

    'min' => [
        'numeric' => 'يجب ألا تقل قيمة :attribute عن :min.',
        'string' => 'يجب ألا يقل حقل :attribute عن :min أحرف.',
        'array' => 'يجب أن يحتوي حقل :attribute على :min عناصر على الأقل.',
    ],

    'max' => [
        'numeric' => 'يجب ألا تزيد قيمة :attribute عن :max.',
        'string' => 'يجب ألا يزيد حقل :attribute عن :max حرفاً.',
        'array' => 'يجب ألا يحتوي حقل :attribute على أكثر من :max عناصر.',
    ],

    'attributes' => [

        'name' => 'الاسم',
        'email' => 'البريد الإلكتروني',
        'phone' => 'رقم الهاتف',
        'password' => 'كلمة المرور',
        'current_password' => 'كلمة المرور الحالية',
        'password_confirmation' => 'تأكيد كلمة المرور',
        'age' => 'العمر',
        'booking_id' => 'الحجز',
        'time_slot_id' => 'موعد الزيارة',
        'tickets' => 'التذاكر',
        'tickets.*' => 'عدد التذاكر',
        'rating' => 'التقييم',
        'review_comment' => 'التعليق',
        'language' => 'اللغة',
        'child_answer' => 'الإجابة',

    ],

];