<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->index(['verification_status', 'status', 'deleted_at', 'expires_at'], 'idx_products_catalog_active');
            $table->index(['verification_status', 'created_at'], 'idx_products_verif_created');
            $table->index(['seller_id', 'status'], 'idx_products_seller_status');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->index(['product_id', 'sort_order'], 'idx_product_images_product_sort');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->index(['buyer_id', 'updated_at'], 'idx_conversations_buyer_updated');
            $table->index(['seller_id', 'updated_at'], 'idx_conversations_seller_updated');
            $table->index('updated_at', 'idx_conversations_updated');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->index(['conversation_id', 'read_at', 'sender_id'], 'idx_messages_conv_read_sender');
            $table->index(['conversation_id', 'type', 'offer_status'], 'idx_messages_conv_type_offer');
        });

        Schema::table('marketplace_deals', function (Blueprint $table) {
            $table->index(['conversation_id', 'status'], 'idx_deals_conv_status');
            $table->index(['product_id', 'status'], 'idx_deals_product_status');
            $table->index(['status', 'created_at'], 'idx_deals_status_created');
            $table->index(['buyer_id', 'status'], 'idx_deals_buyer_status');
            $table->index(['seller_id', 'status'], 'idx_deals_seller_status');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_reports_status_created');
            $table->index('marketplace_deal_id', 'idx_reports_deal_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index(['reviewee_id', 'id'], 'idx_reviews_reviewee_id');
            $table->index(['reviewer_id', 'id'], 'idx_reviews_reviewer_id');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'type', 'reference_id', 'is_read'], 'idx_notif_user_type_ref_read');
            $table->index(['reference_id', 'type'], 'idx_notif_ref_type');
            $table->index('created_at', 'idx_notif_created');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index(['role', 'status'], 'idx_users_role_status');
        });

        Schema::table('admin_audit_logs', function (Blueprint $table) {
            $table->index(['category', 'created_at'], 'idx_audit_cat_created');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_catalog_active');
            $table->dropIndex('idx_products_verif_created');
            $table->dropIndex('idx_products_seller_status');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropIndex('idx_product_images_product_sort');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropIndex('idx_conversations_buyer_updated');
            $table->dropIndex('idx_conversations_seller_updated');
            $table->dropIndex('idx_conversations_updated');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex('idx_messages_conv_read_sender');
            $table->dropIndex('idx_messages_conv_type_offer');
        });

        Schema::table('marketplace_deals', function (Blueprint $table) {
            $table->dropIndex('idx_deals_conv_status');
            $table->dropIndex('idx_deals_product_status');
            $table->dropIndex('idx_deals_status_created');
            $table->dropIndex('idx_deals_buyer_status');
            $table->dropIndex('idx_deals_seller_status');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->dropIndex('idx_reports_status_created');
            $table->dropIndex('idx_reports_deal_id');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex('idx_reviews_reviewee_id');
            $table->dropIndex('idx_reviews_reviewer_id');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('idx_notif_user_type_ref_read');
            $table->dropIndex('idx_notif_ref_type');
            $table->dropIndex('idx_notif_created');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role_status');
        });

        Schema::table('admin_audit_logs', function (Blueprint $table) {
            $table->dropIndex('idx_audit_cat_created');
        });
    }
};
