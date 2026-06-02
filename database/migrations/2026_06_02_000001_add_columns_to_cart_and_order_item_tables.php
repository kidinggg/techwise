<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (! Schema::hasColumn('carts', 'user_id')) {
                $table->foreignId('user_id')
                    ->after('id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->unique('user_id');
            }
        });

        Schema::table('cart_items', function (Blueprint $table) {
            if (! Schema::hasColumn('cart_items', 'cart_id')) {
                $table->foreignId('cart_id')
                    ->after('id')
                    ->constrained('carts')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('cart_items', 'product_id')) {
                $table->foreignId('product_id')
                    ->after('cart_id')
                    ->constrained('products')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('cart_items', 'product_variant_id')) {
                $table->foreignId('product_variant_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('product_variants')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('cart_items', 'quantity')) {
                $table->unsignedInteger('quantity')->default(1)->after('product_variant_id');
            }

            $table->unique(['cart_id', 'product_id', 'product_variant_id'], 'cart_items_unique_product_variant');
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (! Schema::hasColumn('order_items', 'order_id')) {
                $table->foreignId('order_id')
                    ->after('id')
                    ->constrained('orders')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('order_items', 'product_id')) {
                $table->foreignId('product_id')
                    ->nullable()
                    ->after('order_id')
                    ->constrained('products')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('order_items', 'product_variant_id')) {
                $table->foreignId('product_variant_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('product_variants')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('order_items', 'product_name')) {
                $table->string('product_name')->after('product_variant_id');
            }

            if (! Schema::hasColumn('order_items', 'price')) {
                $table->decimal('price', 15, 2)->after('product_name');
            }

            if (! Schema::hasColumn('order_items', 'quantity')) {
                $table->unsignedInteger('quantity')->after('price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (Schema::hasColumn('order_items', 'product_variant_id')) {
                $table->dropForeign(['product_variant_id']);
            }

            if (Schema::hasColumn('order_items', 'product_id')) {
                $table->dropForeign(['product_id']);
            }

            if (Schema::hasColumn('order_items', 'order_id')) {
                $table->dropForeign(['order_id']);
            }

            $table->dropColumn([
                'order_id',
                'product_id',
                'product_variant_id',
                'product_name',
                'price',
                'quantity',
            ]);
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropUnique('cart_items_unique_product_variant');

            if (Schema::hasColumn('cart_items', 'product_variant_id')) {
                $table->dropForeign(['product_variant_id']);
            }

            if (Schema::hasColumn('cart_items', 'product_id')) {
                $table->dropForeign(['product_id']);
            }

            if (Schema::hasColumn('cart_items', 'cart_id')) {
                $table->dropForeign(['cart_id']);
            }

            $table->dropColumn([
                'cart_id',
                'product_id',
                'product_variant_id',
                'quantity',
            ]);
        });

        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'user_id')) {
                $table->dropUnique(['user_id']);
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
    }
};
