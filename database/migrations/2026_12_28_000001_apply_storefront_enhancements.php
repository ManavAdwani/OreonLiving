<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'marketing_consent')) {
                $table->boolean('marketing_consent')->default(false)->after('is_active');
            }
            if (! Schema::hasColumn('users', 'marketing_consent_at')) {
                $table->timestamp('marketing_consent_at')->nullable()->after('marketing_consent');
            }
        });

        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'payment_reference')) {
                $table->string('payment_reference')->nullable()->after('payment_status');
            }
            if (! Schema::hasColumn('orders', 'upi_discount_applied')) {
                $table->decimal('upi_discount_applied', 10, 2)->default(0)->after('discount');
            }
            if (! Schema::hasColumn('orders', 'whatsapp_confirmation_sent_at')) {
                $table->timestamp('whatsapp_confirmation_sent_at')->nullable()->after('tracking_url');
            }
            if (! Schema::hasColumn('orders', 'whatsapp_confirmation_status')) {
                $table->string('whatsapp_confirmation_status')->nullable()->after('whatsapp_confirmation_sent_at');
            }
        });

        Schema::table('faqs', function (Blueprint $table): void {
            if (! Schema::hasColumn('faqs', 'product_id')) {
                $table->foreignId('product_id')->nullable()->after('id')->constrained('products')->nullOnDelete();
            }
        });

        if (! Schema::hasTable('upi_rewards')) {
            Schema::create('upi_rewards', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('customer_name');
                $table->string('customer_email')->index();
                $table->string('customer_phone')->index();
                $table->foreignId('earned_order_id')->constrained('orders')->cascadeOnDelete();
                $table->decimal('discount_percent', 5, 2)->default(5.00);
                $table->string('status')->default('eligible')->index(); // eligible, redeemed
                $table->foreignId('redeemed_order_id')->nullable()->constrained('orders')->nullOnDelete();
                $table->timestamp('redeemed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('checkout_otps')) {
            Schema::create('checkout_otps', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('channel')->index(); // email, phone
                $table->string('recipient')->index();
                $table->string('code_hash');
                $table->timestamp('expires_at');
                $table->timestamp('verified_at')->nullable();
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('whatsapp_logs')) {
            Schema::create('whatsapp_logs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
                $table->string('recipient_phone');
                $table->text('message');
                $table->string('provider')->default('log');
                $table->string('status')->default('logged'); // sent, logged, failed
                $table->text('provider_response')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_logs');
        Schema::dropIfExists('checkout_otps');
        Schema::dropIfExists('upi_rewards');

        Schema::table('faqs', function (Blueprint $table): void {
            if (Schema::hasColumn('faqs', 'product_id')) {
                $table->dropConstrainedForeignId('product_id');
            }
        });

        Schema::table('orders', function (Blueprint $table): void {
            $cols = ['payment_reference', 'upi_discount_applied', 'whatsapp_confirmation_sent_at', 'whatsapp_confirmation_status'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            $cols = ['marketing_consent', 'marketing_consent_at'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

