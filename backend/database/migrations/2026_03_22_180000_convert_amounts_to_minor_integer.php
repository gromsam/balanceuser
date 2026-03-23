<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['balances', 'operations'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            if (! $this->amountColumnIsLegacyDecimal($table)) {
                continue;
            }
            $this->convertTable($table);
        }
    }

    private function amountColumnIsLegacyDecimal(string $table): bool
    {
        $type = Schema::getColumnType($table, 'amount');

        return in_array($type, ['decimal', 'numeric', 'float', 'double', 'real'], true);
    }

    public function down(): void
    {
        // Irreversible without losing precision assumptions
    }

    private function convertTable(string $table): void
    {
        Schema::table($table, function (Blueprint $blueprint): void {
            $blueprint->unsignedBigInteger('amount_minor_tmp')->default(0);
        });

        $rows = DB::table($table)->select('id', 'amount')->get();
        foreach ($rows as $row) {
            $major = (float) $row->amount;
            $minor = (int) round($major * 100);
            DB::table($table)->where('id', $row->id)->update(['amount_minor_tmp' => $minor]);
        }

        Schema::table($table, function (Blueprint $blueprint): void {
            $blueprint->dropColumn('amount');
        });

        Schema::table($table, function (Blueprint $blueprint): void {
            $blueprint->renameColumn('amount_minor_tmp', 'amount');
        });
    }
};
