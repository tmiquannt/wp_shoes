<?php

declare(strict_types=1);

$errors = [];
$requiredStatuses = ['pending', 'on-hold', 'processing', 'completed', 'cancelled', 'failed', 'refunded'];
$docs = [
    dirname(__DIR__) . '/docs/production/order-operations.md',
    dirname(__DIR__) . '/docs/production/email-and-status-matrix.md',
];

foreach ($docs as $doc) {
    if (!is_file($doc)) {
        $errors[] = "Missing operations document: {$doc}";
    }
}

$matrix = is_file($docs[1]) ? (string) file_get_contents($docs[1]) : '';
foreach ($requiredStatuses as $status) {
    if (stripos($matrix, $status) === false) {
        $errors[] = "Email/status matrix does not mention: {$status}";
    }
}

if ($errors !== []) {
    fwrite(STDERR, "Order operations validation: FAIL\n");
    foreach ($errors as $error) {
        fwrite(STDERR, "- {$error}\n");
    }
    exit(1);
}

fwrite(STDOUT, "Order operations validation: PASS\n");
