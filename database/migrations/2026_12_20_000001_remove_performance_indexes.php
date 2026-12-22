<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function indexes(): array
    {
        return [
            'orders' => [
                'orders_order_datetime_index' => ['order_datetime'],
                'orders_type_order_datetime_index' => ['type', 'order_datetime'],
                'orders_created_at_index' => ['created_at'],
                'orders_place_id_index' => ['place_id'],
                'orders_deleted_at_index' => ['deleted_at'],
            ],
            'order_items' => [
                'order_items_updated_at_index' => ['updated_at'],
                'order_items_deleted_at_index' => ['deleted_at'],
            ],
            'whatsapp_calls' => [
                'whatsapp_calls_status_index' => ['status'],
            ],
            'food_categories' => [
                'food_categories_slug_index' => ['slug'],
            ],
        ];
    }

    public function up(): void
    {
        foreach ($this->indexes() as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table, $indexes) {
                foreach ($indexes as $name => $columns) {
                    if (Schema::hasIndex($table, $name)) {
                        $blueprint->dropIndex($name);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->indexes() as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table, $indexes) {
                foreach ($indexes as $name => $columns) {
                    if (Schema::hasIndex($table, $name)) {
                        continue;
                    }

                    foreach ($columns as $column) {
                        if (! Schema::hasColumn($table, $column)) {
                            continue 2;
                        }
                    }

                    $blueprint->index($columns, $name);
                }
            });
        }
    }
};
