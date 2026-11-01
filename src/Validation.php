<?php

declare(strict_types=1);

require_once __DIR__ . '/Money.php';

/**
 * Checks that a new application form is complete and well formed (not whether it is eligible).
 * Returns [clean values, list of errors].
 */
final class Validation
{
    /** @return array{0: array<string, mixed>, 1: list<string>} */
    public static function applicationForm(array $input): array
    {
        $errors = [];
        $clean = [];

        $clean['customer_name'] = trim((string) ($input['customer_name'] ?? ''));
        if ($clean['customer_name'] === '' || mb_strlen($clean['customer_name']) > 100) {
            $errors[] = 'Customer name is required (up to 100 characters).';
        }

        $clean['phone'] = trim((string) ($input['phone'] ?? ''));
        if (!preg_match('/^0\d{10}$/', $clean['phone'])) {
            $errors[] = 'Phone must be 11 digits starting with 0.';
        }

        $dob = (string) ($input['date_of_birth'] ?? '');
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dob);
        if ($date === false || $date->format('Y-m-d') !== $dob) {
            $errors[] = 'Date of birth must be a valid date.';
        }
        $clean['date_of_birth'] = $dob;

        foreach (['net_salary' => 'Monthly net salary', 'existing_repayments' => 'Existing monthly repayments', 'amount' => 'Amount requested'] as $field => $label) {
            $kobo = Money::parseNaira((string) ($input[$field] ?? ''));
            if ($kobo === null) {
                $errors[] = "$label must be an amount in naira, for example 150000 or 150,000.00.";
            } elseif ($field !== 'existing_repayments' && $kobo === 0) {
                $errors[] = "$label must be more than zero.";
            }
            $clean[$field . '_kobo'] = $kobo ?? 0;
        }

        $tenor = filter_var($input['tenor_months'] ?? '', FILTER_VALIDATE_INT);
        if ($tenor === false || $tenor < 0 || $tenor > 120) {
            $errors[] = 'Tenor must be a whole number of months.';
            $tenor = 0;
        }
        $clean['tenor_months'] = (int) $tenor;

        $clean['purpose'] = trim((string) ($input['purpose'] ?? ''));
        if ($clean['purpose'] === '' || mb_strlen($clean['purpose']) > 500) {
            $errors[] = 'Purpose is required (up to 500 characters).';
        }

        return [$clean, $errors];
    }
}
