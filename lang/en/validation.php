<?php

declare(strict_types=1);

return [
    'invoice_json_config' => 'The :attribute field must contain valid invoice configuration.',
    'attributes' => [
        'attendances.*.check_in' => 'check-in time',
        'attendances.*.check_out' => 'check-out time',
        'attendances.*.employee_id' => 'employee',
        'attendances.*.notes' => 'attendance notes',
        'attendances.*.overtime_hours' => 'overtime hours',
        'attendances.*.work_date' => 'work date',
        'attendances.*.worked_hours' => 'hours worked',
        'items.*.allocations' => 'item allocations',
        'items.*.allocations.*.allocation_type' => 'allocation type',
        'items.*.allocations.*.notes' => 'allocation notes',
        'items.*.allocations.*.project_id' => 'allocation project',
        'items.*.allocations.*.quantity' => 'allocation quantity',
        'items.*.financial_account_id' => 'item financial account',
        'items.*.item_id' => 'item',
        'items.*.notes' => 'item notes',
        'items.*.payment_method' => 'item payment method',
        'items.*.quantity' => 'item quantity',
        'items.*.unit_price' => 'unit price',
    ],
];
