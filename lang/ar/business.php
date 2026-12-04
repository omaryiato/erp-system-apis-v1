<?php

declare(strict_types=1);

return [
    'invoice_template_inactive' => 'اختر قالب فاتورة موجودًا ونشطًا.',
    'invoice_config_object' => 'يجب أن يحتوي هذا الحقل على كائن بخصائص مسماة.',
    'invoice_discount_exceeds_line' => 'لا يمكن أن يتجاوز الخصم إجمالي البند قبل الضريبة.',
    'invoice_total_overflow' => 'تتجاوز مبالغ الفاتورة الحد المسموح به.',
    'invoice_bill_to_required' => 'أدخل اسم الطرف المفوتر قبل إصدار الفاتورة.',
    'invoice_items_required' => 'أضف بندًا واحدًا على الأقل قبل إصدار الفاتورة.',
    'invoice_due_before_issue' => 'يجب أن يكون تاريخ الاستحقاق في تاريخ الإصدار أو بعده.',
    'party_has_cash_transactions' => 'لا يمكن حذف الطرف لوجود حركات نقدية مرتبطة به.',
    'party_must_be_active' => 'يجب اختيار طرف موجود وفعّال.',
    'account_has_cheques' => 'لا يمكن حذف حساب مالي مرتبط بشيكات.',
    'allocation_exceeds_remaining' => 'كمية التخصيص المطلوبة (:requested) تتجاوز الكمية المتبقية (:remaining).',
    'asset_category_has_assets' => 'لا يمكن حذف التصنيف لوجود أصول مرتبطة به.',
    'asset_has_related_records' => 'لا يمكن حذف الأصل بسبب وجود سجلات صيانة أو مصروفات مرتبطة به.',
    'cheque_cannot_be_deleted' => 'لا يمكن حذف شيك مودع أو مصفّى.',
    'cheque_cannot_be_edited' => 'لا يمكن تعديل شيك مصفّى أو ملغى.',
    'cheque_details_required' => 'بيانات الشيك مطلوبة.',
    'cheque_method_cannot_be_changed' => 'لا يمكن تغيير طريقة الدفع بالشيك من خلال هذا المسار.',
    'document_deleted' => 'لا يمكن إضافة إصدار إلى مستند محذوف.',
    'document_file_missing' => 'ملف المستند غير موجود في التخزين.',
    'document_version_missing' => 'إصدار المستند غير موجود.',
    'duplicate_cheque_number' => 'رقم الشيك مستخدم بالفعل لهذا الحساب المالي.',
    'expense_has_payment' => 'المصروف مرتبط بحركة دفع بالفعل.',
    'payment_exceeds_remaining' => 'مبلغ الدفعة يتجاوز المبلغ المتبقي.',
    'payroll_period_closed' => 'فترة الرواتب مغلقة بالفعل.',
    'purchase_has_payment' => 'عملية الشراء مرتبطة بحركة دفع بالفعل.',
    'revenue_has_payment' => 'سجل الإيراد مرتبط بحركة دفع بالفعل.',
    'transaction_cannot_be_edited' => 'لا يمكن تعديل هذه الحركة من خلال هذا المسار.',
];
