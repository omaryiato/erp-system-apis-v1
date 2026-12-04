<?php

declare(strict_types=1);

return [
    'invoice_template_inactive' => 'Select an existing active invoice template.',
    'invoice_config_object' => 'This field must contain an object with named properties.',
    'invoice_discount_exceeds_line' => 'The discount cannot exceed the line subtotal.',
    'invoice_total_overflow' => 'The invoice amounts exceed the supported limit.',
    'invoice_bill_to_required' => 'Enter the billing name before issuing the invoice.',
    'invoice_items_required' => 'Add at least one item before issuing the invoice.',
    'invoice_due_before_issue' => 'The due date must be on or after the issue date.',
    'party_has_cash_transactions' => 'This party cannot be deleted because it has cash transactions.',
    'party_must_be_active' => 'Select an existing active party.',
    'account_has_cheques' => 'Cannot delete a financial account that has cheques.',
    'allocation_exceeds_remaining' => 'The requested allocation quantity (:requested) exceeds the remaining quantity (:remaining).',
    'asset_category_has_assets' => 'Cannot delete category because it contains assets.',
    'asset_has_related_records' => 'Cannot delete asset because it has maintenance or expense records.',
    'cheque_cannot_be_deleted' => 'A deposited or cleared cheque cannot be deleted.',
    'cheque_cannot_be_edited' => 'A cleared or cancelled cheque cannot be edited.',
    'cheque_details_required' => 'Cheque details are required.',
    'cheque_method_cannot_be_changed' => 'This endpoint cannot change a cheque payment method.',
    'document_deleted' => 'Cannot add a version to a deleted document.',
    'document_file_missing' => 'Document file not found in storage.',
    'document_version_missing' => 'Document version not found.',
    'duplicate_cheque_number' => 'Cheque number already exists for this financial account.',
    'expense_has_payment' => 'This expense already has a payment transaction.',
    'payment_exceeds_remaining' => 'Payment amount exceeds the remaining amount.',
    'payroll_period_closed' => 'Payroll period is already closed.',
    'purchase_has_payment' => 'This purchase already has a payment transaction.',
    'revenue_has_payment' => 'This revenue already has a payment transaction.',
    'transaction_cannot_be_edited' => 'This transaction cannot be edited through this endpoint.',
];
