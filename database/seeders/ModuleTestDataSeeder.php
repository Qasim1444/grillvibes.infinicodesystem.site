<?php

namespace Database\Seeders;

use Database\Factories\TestTableRowFactory;
use Illuminate\Database\Seeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Opt-in sample data for module testing. Never called by DatabaseSeeder.
 * Uses the actual MySQL schema and existing parent records.
 */
class ModuleTestDataSeeder extends Seeder
{
    private const TABLES = [
        'branches', 'places', 'food_categories', 'food_items', 'media',
        'ingredients', 'recipe_items', 'stock_levels', 'stock_movements',
        'vendors', 'purchase_orders', 'purchase_order_items', 'goods_receipts', 'goods_receipt_items',
        'dining_tables', 'orders', 'order_items', 'reservations', 'waitlist_entries',
        'qr_codes', 'qr_sessions', 'kds_stations',
        'petty_cash_accounts', 'petty_cash_transactions', 'expenses', 'expense_vouchers',
        'assets', 'maintenance_records',
        'designations', 'users', 'leave_types', 'leaves', 'attendances', 'overtimes',
        'loans', 'loan_repayments', 'deductions', 'payroll_runs', 'payslips',
        'customers', 'feedbacks', 'promo_codes', 'promo_redemptions', 'discount_campaigns',
        'loyalty_transactions', 'whatsapp_messages', 'whatsapp_calls',
        'blog_categories', 'blog_tags', 'blog_posts', 'blog_comments',
    ];

    private array $columns = [];
    private array $references = [];
    private array $ids = [];
    private array $visiting = [];
    private array $done = [];
    private string $password;

    public function run(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql'
            || DB::selectOne('SELECT DATABASE() AS name')->name !== 'u450897832_grillvibes') {
            throw new \RuntimeException('This seeder only runs on u450897832_test.');
        }

        $count = max(1, min(2000000, (int) env('MODULE_TEST_ROWS', 2000000)));
        $this->password = Hash::make(Str::random(48));
        foreach (DB::select('SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() ORDER BY TABLE_NAME, ORDINAL_POSITION') as $column) {
            $this->columns[$column->TABLE_NAME][] = $column;
        }
        foreach (DB::select('SELECT TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL') as $ref) {
            $this->references[$ref->TABLE_NAME][$ref->COLUMN_NAME] = $ref;
        }
        $resume = env('MODULE_TEST_RESUME_FROM');
        if ($resume && ! in_array($resume, self::TABLES, true)) {
            throw new \RuntimeException('Unknown resume table.');
        }
        foreach (self::TABLES as $table) {
            if ($resume && $table !== $resume) {
                continue;
            }
            $resume = null;
            $this->seedTable($table, $count);
        }
    }

    private function seedTable(string $table, int $count): void
    {
        if (isset($this->done[$table]) || ! isset($this->columns[$table])) {
            return;
        }
        if (isset($this->visiting[$table])) {
            throw new \RuntimeException("Circular required reference to {$table}");
        }
        $this->visiting[$table] = true;
        foreach ($this->references[$table] ?? [] as $column => $ref) {
            if ($ref->REFERENCED_TABLE_NAME === $table) {
                continue;
            }
            $parent = $ref->REFERENCED_TABLE_NAME;
            if (! DB::table($parent)->exists()) {
                $this->seedTable($parent, $count);
            }
        }

        for ($i = 0; $i < $count; $i++) {
            $inserted = false;
            for ($attempt = 0; $attempt < 20 && ! $inserted; $attempt++) {
                $attributes = [];
                foreach ($this->columns[$table] as $column) {
                    $name = $column->COLUMN_NAME;
                    if (str_contains($column->EXTRA, 'auto_increment') || str_contains($column->EXTRA, 'GENERATED')) {
                        continue;
                    }
                    $ref = $this->references[$table][$name] ?? null;
                    if ($ref) {
                        if ($ref->REFERENCED_TABLE_NAME === $table && $column->IS_NULLABLE === 'YES') {
                            $attributes[$name] = null;
                            continue;
                        }
                        $key = $ref->REFERENCED_TABLE_NAME.'.'.$ref->REFERENCED_COLUMN_NAME;
                        $this->ids[$key] ??= DB::table($ref->REFERENCED_TABLE_NAME)->limit(1000)->pluck($ref->REFERENCED_COLUMN_NAME)->all();
                        if (! $this->ids[$key]) {
                            if ($column->IS_NULLABLE === 'YES') {
                                $attributes[$name] = null;
                                continue;
                            }
                            throw new \RuntimeException("Missing parent for {$table}.{$name}");
                        }
                        $attributes[$name] = $this->ids[$key][array_rand($this->ids[$key])];
                        continue;
                    }
                    $attributes[$name] = $this->value($table, $column);
                }
                $row = TestTableRowFactory::new()->state($attributes)->raw();
                try {
                    DB::table($table)->insert($row);
                    $inserted = true;
                } catch (QueryException $exception) {
                    if (($exception->errorInfo[1] ?? null) !== 1062) {
                        throw $exception;
                    }
                }
            }
            if (! $inserted) {
                throw new \RuntimeException("Unique key space exhausted for {$table}");
            }
        }
        unset($this->visiting[$table]);
        $this->done[$table] = true;
        $this->command?->info("{$table}: added {$count}");
    }

    private function value(string $table, object $column): mixed
    {
        $name = $column->COLUMN_NAME;
        $type = strtolower($column->COLUMN_TYPE);
        if ($name === 'status' && $column->COLUMN_DEFAULT !== null
            && $column->COLUMN_DEFAULT !== 'NULL' && ! str_starts_with($type, 'enum(')) {
            return trim((string) $column->COLUMN_DEFAULT, "'");
        }
        if ($name === 'password') {
            return $this->password;
        }
        if (str_starts_with($type, 'enum(')) {
            preg_match_all("/'([^']*)'/", $type, $matches);
            return fake()->randomElement($matches[1]);
        }
        if ($name === 'email') {
            return Str::uuid().'@example.test';
        }
        if (preg_match('/^(tinyint|smallint|mediumint|bigint|int|decimal|float|double|bit)/', $type)) {
            return str_starts_with($type, 'tinyint(1)') ? 1 : random_int(1, 100);
        }
        if (str_starts_with($type, 'timestamp') || str_starts_with($type, 'datetime')) {
            return now()->format('Y-m-d H:i:s');
        }
        if ($table === 'payroll_runs' && $name === 'month') {
            return now()->startOfMonth()->subMonths(random_int(0, 239))->toDateString();
        }
        if ($table === 'attendances' && $name === 'date') {
            return now()->subDays(random_int(0, 730))->toDateString();
        }
        if (str_starts_with($type, 'date')) {
            return now()->toDateString();
        }
        if (str_starts_with($type, 'time')) {
            return '12:00:00';
        }
        if (str_starts_with($type, 'json')) {
            return '{}';
        }
        if ($column->IS_NULLABLE === 'YES' && ($column->COLUMN_DEFAULT === null || $column->COLUMN_DEFAULT === 'NULL')
            && ! in_array($name, ['name', 'title', 'code', 'slug'], true)) {
            return null;
        }
        if ($column->COLUMN_DEFAULT !== null) {
            return $column->COLUMN_DEFAULT;
        }
        preg_match('/(?:var)?char\((\d+)\)/', $type, $length);
        $value = in_array($name, ['name', 'title'], true)
            ? 'Test '.Str::random(12)
            : 'test-'.Str::random(20);
        return isset($length[1]) ? substr($value, 0, (int) $length[1]) : $value;
    }
}
