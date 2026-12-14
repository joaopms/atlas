<?php

namespace App\Domains\Expenses\Services\GoCardless\Dtos;

final readonly class Transaction
{
    public function __construct(
        public ?string $transactionId,
        public ?string $entryReference,
        public ?string $bookingDate,
        public string $valueDate,
        public float $amount,
        public string $currency,
        public string $description,
    ) {}

    public static function fromResponse(array $data): Transaction
    {
        return new self(
            $data['transactionId'] ?? null,
            $data['entryReference'] ?? null,
            $data['bookingDate'] ?? null,
            $data['valueDate'],
            (float) $data['transactionAmount']['amount'],
            $data['transactionAmount']['currency'],
            $data['remittanceInformationUnstructured']
                ?? $data['remittanceInformationStructured']
                ?? implode('', $data['remittanceInformationUnstructuredArray'] ?? [])
        );
    }
}
