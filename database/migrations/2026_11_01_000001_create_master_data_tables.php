<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airlines', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('code', 10);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('aircraft', function (Blueprint $t) {
            $t->id();
            $t->foreignId('airline_id')->constrained('airlines')->restrictOnDelete();
            $t->string('registration_number', 20);
            $t->string('model', 100);
            $t->unsignedInteger('capacity');
            $t->string('status', 20);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('gates', function (Blueprint $t) {
            $t->id();
            $t->string('code', 10);
            $t->string('terminal', 50);
            $t->string('status', 20);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('runways', function (Blueprint $t) {
            $t->id();
            $t->string('code', 10);
            $t->string('status', 20);
            $t->timestamps();
            $t->softDeletes();
        });

        // BR-15: الفرادة بين السجلات غير المحذوفة فقط (PostgreSQL و SQLite).
        if (in_array(DB::getDriverName(), ['pgsql', 'sqlite'], true)) {
            foreach (['airlines' => 'code', 'aircraft' => 'registration_number', 'gates' => 'code', 'runways' => 'code'] as $table => $column) {
                DB::statement("CREATE UNIQUE INDEX {$table}_{$column}_active_unique ON {$table} ({$column}) WHERE deleted_at IS NULL");
            }
        }
    }

    public function down(): void
    {
        foreach (['aircraft', 'airlines', 'gates', 'runways'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
