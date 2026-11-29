<?php

declare(strict_types=1);

use App\Models\BillingGroup;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recruitments', function (Blueprint $table): void {
            $table->foreignIdFor(BillingGroup::class)
                ->nullable()
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('recruitments', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('billing_group_id');
        });
    }
};