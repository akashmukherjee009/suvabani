<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('volunteer_inquiries')) {
            return;
        }

        Schema::table('volunteer_inquiries', function (Blueprint $table) {
            if (!Schema::hasColumn('volunteer_inquiries', 'aadhar_front_path')) {
                $table->string('aadhar_front_path')->nullable()->after('aadhar_card_path');
            }
            if (!Schema::hasColumn('volunteer_inquiries', 'aadhar_back_path')) {
                $table->string('aadhar_back_path')->nullable()->after('aadhar_front_path');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('volunteer_inquiries')) {
            return;
        }

        Schema::table('volunteer_inquiries', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('volunteer_inquiries', 'aadhar_front_path')) {
                $columns[] = 'aadhar_front_path';
            }
            if (Schema::hasColumn('volunteer_inquiries', 'aadhar_back_path')) {
                $columns[] = 'aadhar_back_path';
            }
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
