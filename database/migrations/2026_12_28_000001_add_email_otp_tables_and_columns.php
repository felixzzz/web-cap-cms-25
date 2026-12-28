<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'failed_login_attempts')) {
                $table->unsignedTinyInteger('failed_login_attempts')->default(0)->after('to_be_logged_out');
            }

            if (! Schema::hasColumn('users', 'otp_codes_sent')) {
                $table->unsignedTinyInteger('otp_codes_sent')->default(0)->after('failed_login_attempts');
            }

            if (! Schema::hasColumn('users', 'otp_locked_until')) {
                $table->timestamp('otp_locked_until')->nullable()->after('otp_codes_sent');
            }

            if (! Schema::hasColumn('users', 'otp_lock_reason')) {
                $table->string('otp_lock_reason')->nullable()->after('otp_locked_until');
            }
        });

        if (! Schema::hasTable('login_otps')) {
            Schema::create('login_otps', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('code_hash');
                $table->unsignedTinyInteger('delivery_number')->default(1);
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamp('expires_at')->index();
                $table->timestamp('consumed_at')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'consumed_at']);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('login_otps');

        Schema::table('users', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('users', 'failed_login_attempts') ? 'failed_login_attempts' : null,
                Schema::hasColumn('users', 'otp_codes_sent') ? 'otp_codes_sent' : null,
                Schema::hasColumn('users', 'otp_locked_until') ? 'otp_locked_until' : null,
                Schema::hasColumn('users', 'otp_lock_reason') ? 'otp_lock_reason' : null,
            ]);

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
