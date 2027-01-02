<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'string'   => 'حقل :attribute يجب أن يكون نصاً.',
    'numeric'  => 'حقل :attribute يجب أن يكون رقماً.',
    'integer'  => 'حقل :attribute يجب أن يكون عدداً صحيحاً.',
    'array'    => 'حقل :attribute يجب أن يكون قائمة.',
    'min'      => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
        'string'  => 'حقل :attribute يجب ألا يقل عن :min محارف.',
        'array'   => 'حقل :attribute يجب أن يحتوي على :min عنصر على الأقل.',
        'file'    => 'حجم :attribute يجب ألا يقل عن :min كيلوبايت.',
    ],
    'max'      => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string'  => 'حقل :attribute يجب ألا يزيد عن :max محارف.',
        'array'   => 'حقل :attribute يجب ألا يزيد عن :max عنصر.',
        'file'    => 'حجم :attribute يجب ألا يزيد عن :max كيلوبايت.',
    ],
    'digits'          => 'حقل :attribute يجب أن يتكوّن من :digits أرقام.',
    'starts_with'     => 'حقل :attribute يجب أن يبدأ بـ :values.',
    'unique'          => ':attribute مستخدم من قبل.',
    'exists'          => ':attribute غير موجود.',
    'confirmed'       => 'تأكيد :attribute غير مطابق.',
    'distinct'        => 'حقل :attribute مكرر.',
    'in'              => 'قيمة :attribute غير صحيحة.',
    'uuid'            => 'قيمة :attribute غير صحيحة.',
    'date'            => 'حقل :attribute ليس تاريخاً صحيحاً.',
    'after'           => 'حقل :attribute يجب أن يكون بعد :date.',
    'after_or_equal'  => 'حقل :attribute يجب أن يكون :date أو بعده.',
    'before'          => 'حقل :attribute يجب أن يكون قبل :date.',
    'before_or_equal' => 'حقل :attribute يجب أن يكون :date أو قبله.',
    'image'           => ':attribute يجب أن يكون صورة.',
    'mimes'           => ':attribute يجب أن يكون من نوع: :values.',
    'uploaded'        => 'تعذّر رفع :attribute.',

    'email'           => 'حقل :attribute ليس بريداً إلكترونياً صحيحاً.',

    'custom' => [
        'items.*.return_date' => [
            'after'           => 'تاريخ الإرجاع يجب أن يكون بعد اليوم.',
            'before_or_equal' => 'مدة الاستعارة لا تتجاوز 30 يوماً.',
        ],
    ],

    'attributes' => [
        'email' => 'البريد الإلكتروني', 'verified_email' => 'البريد الإلكتروني', 'stars' => 'التقييم', 'channel' => 'طريقة الإرسال',
        'name' => 'الاسم', 'phone' => 'رقم الهاتف', 'password' => 'كلمة المرور', 'code' => 'رمز التحقق',
        'title' => 'العنوان', 'author' => 'المؤلف', 'category_id' => 'التصنيف', 'quantity' => 'الكمية',
        'price' => 'السعر', 'description' => 'الوصف', 'cover_image' => 'صورة الغلاف', 'amount' => 'المبلغ',
        'location_info' => 'العنوان', 'payment_info' => 'معلومات الدفع', 'payment_method' => 'طريقة الدفع',
        'payment_status' => 'حالة الدفع', 'status' => 'الحالة', 'items' => 'الكتب',
        'items.*.book_id' => 'الكتاب', 'items.*.quantity' => 'الكمية', 'items.*.return_date' => 'تاريخ الإرجاع',
        'first_name' => 'الاسم الأول', 'last_name' => 'الكنية', 'bio' => 'النبذة', 'birth_date' => 'تاريخ الميلاد',
        'from' => 'تاريخ البداية', 'to' => 'تاريخ النهاية',
    ],
];
