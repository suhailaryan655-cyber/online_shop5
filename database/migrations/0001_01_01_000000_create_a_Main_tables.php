<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->id('ROLE_ID');
            $table->string('ROLE_NAME');
            $table->timestamp('CREATED_AT')->nullable();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 30)->nullable(false); // Username cannot be null
            $table->string('email', 50)->unique()->nullable(false); // Email cannot be null
            $table->string('full_name', 50)->nullable(false); // Full name cannot be null
            $table->bigInteger('phone', false, true)->nullable(); // Phone number
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255)->nullable(false); // Password cannot be null
            $table->rememberToken();
            $table->timestamps();
            $table->unsignedBigInteger('role_id')->nullable(false); // Role ID cannot be null

            // Constraints
            $table->primary('id', 'use_us_id_pk'); // Primary key constraint
            $table->foreign('role_id', 'use_ro_id_fk')
                ->references('role_id')->on('user_roles')
                ->onDelete('cascade'); // Foreign key constraint
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });


        // Create vendors table
        Schema::create('vendors', function (Blueprint $table) {
            $table->bigIncrements('vendor_id'); // Auto-incrementing ID
            $table->string('name', 60);
            $table->date('birth_date');
            $table->char('gender', 1)->default('m');
            $table->string('email', 50)->unique(); // Unique email
            $table->string('password', 255);
            $table->bigInteger('phone')->unique(); // Unique phone
            $table->string('grocery_name', 60);
            $table->string('grocery_location', 60);
            $table->tinyInteger('accept_conditions')->default(0);
            $table->string('retrieve_email', 50)->nullable();
            $table->unsignedBigInteger('role_id')->default(5);
            $table->rememberToken();
            $table->timestamps(); // Automatically creates created_at and updated_at

            // Foreign key constraint
            $table->foreign('role_id')->references('role_id')->on('user_roles');
        });

        Schema::create('vendor_accounts', function (Blueprint $table) {
            $table->bigIncrements('account_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('vendor_id'); // Ensure this matches vendors.vendor_id
            $table->decimal('account', 10, 4);
            $table->decimal('withdrawal_amount', 10, 4);
            $table->date('withdrawal_date');
            $table->date('updated_account_date');
            $table->tinyInteger('account_status')->default(1);

            $table->primary('account_id');
            $table->foreign('vendor_id')->references('vendor_id')->on('vendors')->onDelete('cascade');
        });

        Schema::create('vendor_accounts_nf', function (Blueprint $table) {
            $table->bigIncrements('account_id'); // Auto-incrementing ID
            $table->unsignedInteger('fiscal_year')->default(2025);
            $table->tinyInteger('month_number')->default(1);
            $table->tinyInteger('month_status')->default(0);

            $table->foreign('account_id')->references('account_id')->on('vendor_accounts')->onDelete('cascade');
        });

        // Create password_reset_tokens_vendors table
        Schema::create('password_reset_tokens_vendors', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Create sessions_vendors table
        Schema::create('sessions_vendors', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('vendor_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('vendor_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements('category_id'); // Auto-incrementing ID
            $table->string('name', 60);
            $table->string('description', 1500);
            $table->decimal('commission', 10, 2);
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('category_id');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('product_id'); // Auto-incrementing ID
            $table->decimal('price', 10, 2);
            $table->unsignedBigInteger('vendor_id');
            $table->integer('quantity');
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('product_id');
            $table->foreign('vendor_id')->references('vendor_id')->on('vendors')->onDelete('cascade'); // Ensure the vendors table exists
        });

        Schema::create('products_details', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id');
            $table->string('name', 60);
            $table->string('description', 1500);
            $table->unsignedBigInteger('category_id');

            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
            $table->foreign('category_id')->references('category_id')->on('categories')->onDelete('cascade');
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->bigIncrements('address_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');

            $table->primary('address_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('addresses_details', function (Blueprint $table) {
            $table->unsignedBigInteger('address_id');
            $table->string('street', 60);
            $table->string('city', 60);
            $table->string('state', 60)->nullable();
            $table->string('zip_code', 60)->nullable();
            $table->string('country', 60)->nullable();

            $table->foreign('address_id')->references('address_id')->on('addresses')->onDelete('cascade');
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->bigIncrements('faq_id'); // Auto-incrementing ID
            $table->string('question', 300);
            $table->string('answer', 600);

            $table->primary('faq_id');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('order_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->string('order_date', 20);
            $table->string('status', 15);
            $table->decimal('order_commission', 10, 4);
            $table->decimal('total_amount', 10, 4);
            $table->decimal('total_amount_after', 10, 4);
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('order_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); // Ensure the users table exists
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->bigIncrements('order_item_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->decimal('product_commission', 7, 3);

            $table->primary('order_item_id');
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('user_points', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedInteger('replace_points');
            $table->date('last_replaced_date');
            $table->unsignedInteger('number_of_remaining_points');

            $table->primary('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('user_points_details', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('order_id');
            $table->decimal('order_price', 10, 4);
            $table->decimal('point_price', 10, 4);
            $table->date('date_of_get_point');

            $table->foreign('user_id')->references('user_id')->on('user_points')->onDelete('cascade');
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('payment_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('order_id');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method', 15);
            $table->date('payment_date');
            $table->tinyInteger('status');

            $table->primary('payment_id');
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
        });

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->bigIncrements('payment_method_id'); // Auto-incrementing ID
            $table->string('method_name', 60);
            $table->string('details', 2000)->nullable();

            $table->primary('payment_method_id');
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->bigIncrements('coupon_id'); // Auto-incrementing ID
            $table->string('code', 30);
            $table->string('discount_type', 20);
            $table->decimal('discount_value', 10, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->tinyInteger('usage_limit');

            $table->primary('coupon_id');
        });

        Schema::create('coupons_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('coupon_id');
            $table->unsignedBigInteger('order_id');

            $table->primary(['coupon_id', 'order_id']);
            $table->foreign('coupon_id')->references('coupon_id')->on('coupons')->onDelete('cascade');
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
        });

        Schema::create('discounts', function (Blueprint $table) {
            $table->bigIncrements('discount_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('product_id');
            $table->decimal('discount_value', 4, 2);
            $table->string('discount_description', 1500);
            $table->decimal('price_before', 10, 2);
            $table->decimal('price_after', 10, 2);
            $table->date('start_date');
            $table->date('end_date');

            $table->primary('discount_id');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('gift_cards', function (Blueprint $table) {
            $table->bigIncrements('gift_card_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('order_id')->nullable();
            $table->string('name', 60);
            $table->bigInteger('phone');
            $table->string('email', 50);
            $table->tinyInteger('status')->nullable(); // Default can be set if needed
            $table->timestamps(); // Automatically creates created_at and updated_at
            $table->date('arrived_at')->nullable();

            $table->primary('gift_card_id');
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
        });

        Schema::create('contact', function (Blueprint $table) {
            $table->bigIncrements('contact_id'); // Auto-incrementing ID
            $table->string('email', 50);
            $table->bigInteger('phone');
            $table->string('subject', 60);
            $table->string('message_content', 2000);
            $table->tinyInteger('status')->nullable();
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('contact_id');
        });

        Schema::create('contact_replies', function (Blueprint $table) {
            $table->bigIncrements('contact_reply_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('contact_id');
            $table->unsignedBigInteger('users_id');
            $table->string('email_reply', 50);
            $table->string('message_reply', 2000);
            $table->tinyInteger('status')->nullable();
            $table->date('created_reply_at')->nullable();

            $table->primary('contact_reply_id');
            $table->foreign('contact_id')->references('contact_id')->on('contact')->onDelete('cascade');
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('shopping_cart', function (Blueprint $table) {
            $table->bigIncrements('cart_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('cart_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('abandoned_carts', function (Blueprint $table) {
            $table->bigIncrements('cart_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->foreign('cart_id')->references('cart_id')->on('shopping_cart')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->bigIncrements('wishlist_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('wishlist_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('wishlist_items', function (Blueprint $table) {
            $table->bigIncrements('wishlist_item_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('wishlist_id');
            $table->unsignedBigInteger('product_id');
            $table->date('added_date');

            $table->primary('wishlist_item_id');
            $table->foreign('wishlist_id')->references('wishlist_id')->on('wishlists')->onDelete('cascade');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->bigIncrements('review_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_id');
            $table->tinyInteger('rating');
            $table->string('comments', 2000);
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('review_id');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('inventorys', function (Blueprint $table) {
            $table->bigIncrements('inventory_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('vendor_id');

            $table->primary('inventory_id');
            $table->foreign('vendor_id')->references('vendor_id')->on('vendors')->onDelete('cascade');
        });

        Schema::create('inventory_details', function (Blueprint $table) {
            $table->unsignedBigInteger('inventory_id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('quantity_in_stock', 4, 2);
            $table->date('restock_date');

            $table->foreign('inventory_id')->references('inventory_id')->on('inventorys')->onDelete('cascade');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->bigIncrements('log_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('product_id');
            $table->string('change_type', 20);
            $table->decimal('quantity_changed', 8, 2);
            $table->date('change_date');

            $table->primary('log_id');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('delivery_data', function (Blueprint $table) {
            $table->bigIncrements('dilvery_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('users_id');
            $table->unsignedBigInteger('orders_id');
            $table->unsignedBigInteger('gift_card_id')->nullable();
            $table->string('order_dilvery_loc', 200);
            $table->decimal('quantity_of_order', 4, 2);
            $table->tinyInteger('status')->default(0);
            $table->decimal('dliverying_cost', 10, 2);
            $table->integer('period_of_dilverying');

            $table->primary('dilvery_id');
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('orders_id')->references('order_id')->on('orders')->onDelete('cascade');
            $table->foreign('gift_card_id')->references('gift_card_id')->on('gift_cards')->onDelete('cascade');
        });

        Schema::create('deliver_delivery_data', function (Blueprint $table) {
            $table->bigIncrements('dilvery_id'); // Auto-incrementing ID
            $table->string('dilver_name', 60);
            $table->bigInteger('dilver_phone');
            $table->string('dilver_email', 50);
            $table->string('dilver_card_img', 600);

            $table->primary('dilvery_id');
        });

        Schema::create('company_delivery_data', function (Blueprint $table) {
            $table->bigIncrements('dilvery_id'); // Auto-incrementing ID
            $table->string('dilvery_name', 60);
            $table->bigInteger('account_number');
            $table->bigInteger('phone_com');
            $table->string('dilvery_com_email', 50);

            $table->primary('dilvery_id');
        });

        Schema::create('notifications_users', function (Blueprint $table) {
            $table->bigIncrements('notification_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->string('message', 2000);
            $table->tinyInteger('is_read');
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('notification_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('notifications_vendors', function (Blueprint $table) {
            $table->bigIncrements('notification_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('vendor_id');
            $table->string('message', 2000);
            $table->tinyInteger('is_read');
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('notification_id');
            $table->foreign('vendor_id')->references('vendor_id')->on('vendors')->onDelete('cascade');
        });

        Schema::create('product_attributes', function (Blueprint $table) {
            $table->bigIncrements('attribute_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('product_id');

            $table->primary('attribute_id');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('product_attributes_details', function (Blueprint $table) {
            $table->unsignedBigInteger('attribute_id');
            $table->string('attribute_name', 60);
            $table->decimal('attribute_value', 4, 2);

            $table->foreign('attribute_id')->references('attribute_id')->on('product_attributes')->onDelete('cascade');
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->bigIncrements('image_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('product_id');
            $table->string('primary_image_url', 400);

            $table->primary('image_id');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('product_additional_images', function (Blueprint $table) {
            $table->bigIncrements('image_id'); // Auto-incrementing ID
            $table->string('image_url', 400);

            $table->primary('image_id');
            $table->foreign('image_id')->references('image_id')->on('product_images')->onDelete('cascade');
        });

        Schema::create('product_recommendations', function (Blueprint $table) {
            $table->bigIncrements('recommendation_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->string('reason', 2000);

            $table->primary('recommendation_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('product_tags', function (Blueprint $table) {
            $table->bigIncrements('tag_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('product_id');

            $table->primary('tag_id');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('product_tags_details', function (Blueprint $table) {
            $table->unsignedBigInteger('tag_id');
            $table->string('tag_name', 20);
            $table->string('tag_url', 400);

            $table->foreign('tag_id')->references('tag_id')->on('product_tags')->onDelete('cascade');
        });

        Schema::create('promotions_admin', function (Blueprint $table) {
            $table->bigIncrements('promotion_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('users_id');
            $table->string('title', 60);
            $table->string('description', 2000);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('prom_img_url', 400)->nullable();

            $table->primary('promotion_id');
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('promotions_vendors', function (Blueprint $table) {
            $table->bigIncrements('promotion_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('vendors_id');
            $table->string('title', 60);
            $table->string('description', 2000);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('prom_img_url', 400)->nullable();

            $table->primary('promotion_id');
            $table->foreign('vendors_id')->references('vendor_id')->on('vendors')->onDelete('cascade');
        });

        Schema::create('return_policy', function (Blueprint $table) {
            $table->bigIncrements('policy_id'); // Auto-incrementing ID
            $table->string('description', 3000);
            $table->timestamps(); // Automatically creates created_at and updated_at

            $table->primary('policy_id');
        });

        Schema::create('return_requests', function (Blueprint $table) {
            $table->bigIncrements('return_request_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('user_id');
            $table->decimal('total_price_of_order', 10, 4);
            $table->string('reason', 2000);
            $table->tinyInteger('status');
            $table->date('created_at');

            $table->primary('return_request_id');
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('return_requests_details', function (Blueprint $table) {
            $table->unsignedBigInteger('return_request_id');
            $table->unsignedBigInteger('product_id');
            $table->decimal('price_of_product', 10, 4);

            $table->primary(['return_request_id', 'product_id']);
            $table->foreign('return_request_id')->references('return_request_id')->on('return_requests')->onDelete('cascade');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('sales_reports', function (Blueprint $table) {
            $table->bigIncrements('report_id'); // Auto-incrementing ID
            $table->date('report_date');
            $table->decimal('total_sales', 10, 2);
            $table->decimal('total_orders', 10, 2);

            $table->primary('report_id');
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->bigIncrements('setting_id'); // Auto-incrementing ID
            $table->string('setting_name', 60);
            $table->integer('setting_value');

            $table->primary('setting_id');
        });

        Schema::create('transaction_history', function (Blueprint $table) {
            $table->bigIncrements('transaction_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->decimal('amount', 10, 2);
            $table->date('transaction_date');
            $table->string('transaction_type', 50);

            $table->primary('transaction_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('user_accounts', function (Blueprint $table) {
            $table->bigIncrements('account_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id'); // Ensure this matches users.user_id
            $table->decimal('account', 10, 4);
            $table->date('updated_account_date');
            $table->tinyInteger('account_status')->default(1);

            $table->primary('account_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('user_activity_log', function (Blueprint $table) {
            $table->bigIncrements('log_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->string('activity_type', 20);
            $table->date('activity_date');

            $table->primary('log_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('user_feedback', function (Blueprint $table) {
            $table->bigIncrements('feedback_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->string('feedback_text', 2000);
            $table->date('created_at');

            $table->primary('feedback_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('vendors_categories', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('vendor_id');

            $table->primary(['category_id', 'vendor_id']);
            $table->foreign('category_id')->references('category_id')->on('categories')->onDelete('cascade');
            $table->foreign('vendor_id')->references('vendor_id')->on('vendors')->onDelete('cascade');
        });

        Schema::create('vendor_products', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('vendor_id');

            $table->primary(['product_id', 'vendor_id']);
            $table->foreign('vendor_id')->references('vendor_id')->on('vendors')->onDelete('cascade');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::create('session_tracking_users', function (Blueprint $table) {
            $table->bigIncrements('session_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('user_id');
            $table->date('start_time');
            $table->date('end_time');

            $table->primary('session_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('session_tracking_vendors', function (Blueprint $table) {
            $table->bigIncrements('session_id'); // Auto-incrementing ID
            $table->unsignedBigInteger('vendor_id');
            $table->date('start_time');
            $table->date('end_time');

            $table->primary('session_id');
            $table->foreign('vendor_id')->references('vendor_id')->on('vendors')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');

        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');

        Schema::dropIfExists('user_roles');

        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');

        Schema::dropIfExists('sessions_vendors');
        Schema::dropIfExists('password_reset_tokens_vendors');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('vendor_accounts');
        Schema::dropIfExists('vendor_accounts_nf');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('products');
        Schema::dropIfExists('products_details');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('addresses_details');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('user_points');
        Schema::dropIfExists('user_points_details');
        Schema::dropIfExists('payments');
        Schema::dropIfExists(table: 'coupons');
        Schema::dropIfExists(table: 'coupons_orders');
        Schema::dropIfExists('discounts');
        Schema::dropIfExists('gift_cards');
        Schema::dropIfExists('contact');
        Schema::dropIfExists('contact_replies');
        Schema::dropIfExists('shopping_cart');
        Schema::dropIfExists('abandoned_carts');
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('wishlist_items');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('inventorys');
        Schema::dropIfExists('inventory_details');
        Schema::dropIfExists('inventory_logs');
        Schema::dropIfExists('delivery_data');
        Schema::dropIfExists('deliver_delivery_data');
        Schema::dropIfExists('company_delivery_data');
        Schema::dropIfExists('notifications_users');
        Schema::dropIfExists('notifications_vendors');
        Schema::dropIfExists('payment_methods');
        Schema::dropIfExists('product_attributes');
        Schema::dropIfExists('product_attributes_details');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_additional_images');
        Schema::dropIfExists('product_recommendations');
        Schema::dropIfExists('product_tags');
        Schema::dropIfExists('product_tags_details');
        Schema::dropIfExists('promotions_admin');
        Schema::dropIfExists('promotions_vendors');
        Schema::dropIfExists('return_policy');
        Schema::dropIfExists('return_requests');
        Schema::dropIfExists('return_requests_details');
        Schema::dropIfExists('sales_reports');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('transaction_history');
        Schema::dropIfExists('user_accounts');
        Schema::dropIfExists('user_activity_log');
        Schema::dropIfExists('user_feedback');
        Schema::dropIfExists('vendors_categories');
        Schema::dropIfExists('vendor_products');
        Schema::dropIfExists('session_tracking_users');
        Schema::dropIfExists('session_tracking_vendors');

    }
};
