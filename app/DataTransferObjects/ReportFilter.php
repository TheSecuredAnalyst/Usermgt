<?php

namespace App\DataTransferObjects;

use Carbon\Carbon;

readonly class ReportFilter
{
    public function __construct(
        public Carbon $from,
        public Carbon $to,
        public ?int $officerId = null,
    ) {}

    /**
     * Build a filter from request-style input: range = today|week|month|year|custom,
     * with `from`/`to` used only when range is custom.
     */
    public static function fromRequestInput(string $range, ?string $from, ?string $to, ?int $officerId): self
    {
        [$start, $end] = match ($range) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'year' => [now()->startOfYear(), now()->endOfYear()],
            'custom' => [
                $from ? Carbon::parse($from)->startOfDay() : now()->startOfMonth(),
                $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay(),
            ],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };

        return new self($start, $end, $officerId);
    }

    public function label(): string
    {
        return $this->from->format('M j, Y').' – '.$this->to->format('M j, Y');
    }
}
