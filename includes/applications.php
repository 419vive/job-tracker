<?php
function applicationStatuses(): array
{
    return ['Applied', 'Interview', 'Offer', 'Rejected'];
}

function validateApplicationInput(array $input): array
{
    $statuses = applicationStatuses();
    $data = [
        'company' => trim($input['company'] ?? ''),
        'position' => trim($input['position'] ?? ''),
        'applied_date' => trim($input['applied_date'] ?? date('Y-m-d')),
        'status' => in_array($input['status'] ?? '', $statuses, true) ? $input['status'] : 'Applied',
        'notes' => trim($input['notes'] ?? ''),
    ];
    $errors = [];

    if ($data['company'] === '' || strlen($data['company']) > 100) {
        $errors[] = '公司必填且不可超過 100 字';
    }

    if ($data['position'] === '' || strlen($data['position']) > 100) {
        $errors[] = '職位必填且不可超過 100 字';
    }

    $date = DateTime::createFromFormat('Y-m-d', $data['applied_date']);
    if (!$date || $date->format('Y-m-d') !== $data['applied_date']) {
        $errors[] = '申請日期格式需為 YYYY-MM-DD';
    }

    if (strlen($data['notes']) > 2000) {
        $errors[] = '備註不可超過 2000 字';
    }

    return [$data, $errors];
}
