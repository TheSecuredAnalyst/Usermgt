<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Visitor;
use Illuminate\Support\Collection as SupportCollection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class VisitorsImport implements SkipsEmptyRows, SkipsOnFailure, ToCollection, WithHeadingRow, WithValidation
{
    use Importable, SkipsFailures;

    public int $imported = 0;

    /** @var array<int, string> */
    public array $skippedDuplicates = [];

    private array $officerEmailCache = [];

    public function __construct(private int $createdBy) {}

    public function collection(SupportCollection $rows): void
    {
        foreach ($rows as $index => $row) {
            $phone = trim((string) ($row['phone'] ?? ''));

            if ($phone === '') {
                continue;
            }

            if (Visitor::where('phone', $phone)->exists()) {
                $this->skippedDuplicates[] = 'Row '.($index + 2).": phone {$phone} already exists";

                continue;
            }

            Visitor::create([
                'first_name' => trim((string) $row['first_name']),
                'last_name' => trim((string) $row['last_name']),
                'phone' => $phone,
                'email' => $row['email'] ?? null,
                'address' => $row['address'] ?? null,
                'first_visit_date' => $row['first_visit_date'],
                'is_first_timer' => $this->toBool($row['is_first_timer'] ?? null, default: true),
                'assigned_officer_id' => $this->resolveOfficerId($row['officer_email'] ?? null),
                'fota_interest' => $this->toBool($row['fota_interest'] ?? null, default: null),
                'notes' => $row['notes'] ?? null,
                'created_by' => $this->createdBy,
            ]);

            $this->imported++;
        }
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:150',
            'first_visit_date' => 'required|date',
            'officer_email' => 'nullable|email',
        ];
    }

    private function resolveOfficerId(?string $email): ?int
    {
        $email = $email ? trim($email) : null;

        if (! $email) {
            return null;
        }

        if (! array_key_exists($email, $this->officerEmailCache)) {
            $this->officerEmailCache[$email] = User::where('email', $email)->where('role', 'officer')->first()?->id;
        }

        return $this->officerEmailCache[$email];
    }

    private function toBool(mixed $value, ?bool $default): ?bool
    {
        if ($value === null || $value === '') {
            return $default;
        }

        return in_array(strtolower(trim((string) $value)), ['1', 'yes', 'y', 'true'], true);
    }
}
