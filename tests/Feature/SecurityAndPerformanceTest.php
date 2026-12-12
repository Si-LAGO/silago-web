<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CodPoint;
use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\MarketplaceDeal;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityAndPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
        ]);

        $this->actingAs($user, 'web')
            ->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'));

        $this->actingAs($user, 'web')
            ->getJson('/admin/users')
            ->assertForbidden();
    }

    public function test_suspended_admin_is_blocked_from_admin_panel(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'suspended',
        ]);

        $this->actingAs($admin, 'web')
            ->get('/admin/dashboard')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('web');
    }

    public function test_api_login_does_not_create_web_session_and_issues_token(): void
    {
        $user = User::factory()->create([
            'email' => 'mhs@mhs.polines.ac.id',
            'password' => Hash::make('Secret123!'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'login' => 'mhs@mhs.polines.ac.id',
            'password' => 'Secret123!',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['token', 'user']);

        // Login API tidak boleh membuat sesi web guard.
        $this->assertGuest('web');
    }

    public function test_svg_files_are_rejected_by_storage_controller(): void
    {
        $this->get('/storage/evil.svg')->assertNotFound();
        $this->get('/storage/../.env')->assertNotFound();
    }

    public function test_categories_and_app_config_endpoints_work_and_cache(): void
    {
        Category::create(['name' => 'Buku', 'slug' => 'buku']);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonPath('0.name', 'Buku')
            ->assertJsonPath('0.products_count', 0);

        $this->getJson('/api/v1/app-config')
            ->assertOk()
            ->assertJsonStructure(['max_photos', 'listing_active_days', 'banned_words_enabled', 'report_reasons']);
    }

    public function test_admin_cod_point_update_updates_existing_record_not_duplicate(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $point = CodPoint::create([
            'name' => 'Gerbang Utama',
            'address' => 'Jl. Prof. Soedarto',
            'lat' => -7.052,
            'lng' => 110.435,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'web')
            ->put(route('admin.cod-points.update', $point), [
                'name' => 'Gerbang Utama Baru',
                'address' => 'Jl. Prof. Soedarto No. 1',
                'lat' => -7.053,
                'lng' => 110.436,
                'is_active' => true,
            ])
            ->assertRedirect();

        $this->assertSame(1, CodPoint::count());
        $this->assertDatabaseHas('cod_points', [
            'id' => $point->id,
            'name' => 'Gerbang Utama Baru',
        ]);
    }

    public function test_seller_cannot_change_product_status_during_active_deal(): void
    {
        $seller = User::factory()->create(['status' => 'active']);
        $buyer = User::factory()->create(['status' => 'active']);
        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik-lock']);

        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'name' => 'Laptop',
            'price' => 3000000,
            'status' => 'reserved',
            'verification_status' => 'verified',
        ]);

        $conversation = Conversation::create([
            'product_id' => $product->id,
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
        ]);

        MarketplaceDeal::create([
            'conversation_id' => $conversation->id,
            'product_id' => $product->id,
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'quantity' => 1,
            'agreed_price' => 2900000,
            'status' => 'agreed',
            'agreed_at' => now(),
        ]);

        Sanctum::actingAs($seller);

        $this->postJson("/api/v1/products/{$product->id}/status", [
            'status' => 'available',
        ])->assertStatus(409);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'reserved',
        ]);
    }

    public function test_suspended_seller_product_is_hidden_on_direct_show(): void
    {
        $seller = User::factory()->create(['status' => 'suspended']);
        $buyer = User::factory()->create(['status' => 'active']);
        $category = Category::create(['name' => 'Hobi', 'slug' => 'hobi-susp']);

        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'name' => 'Gitar',
            'price' => 500000,
            'status' => 'available',
            'verification_status' => 'verified',
        ]);

        Sanctum::actingAs($buyer);

        $this->getJson("/api/v1/products/{$product->id}")->assertNotFound();
    }

    public function test_marketplace_deal_hides_completion_hashes_on_serialization(): void
    {
        $seller = User::factory()->create(['status' => 'active']);
        $buyer = User::factory()->create(['status' => 'active']);
        $category = Category::create(['name' => 'Alat', 'slug' => 'alat-hash']);

        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'name' => 'Kalkulator',
            'price' => 150000,
            'status' => 'reserved',
            'verification_status' => 'verified',
        ]);

        $conversation = Conversation::create([
            'product_id' => $product->id,
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
        ]);

        $deal = MarketplaceDeal::create([
            'conversation_id' => $conversation->id,
            'product_id' => $product->id,
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'quantity' => 1,
            'agreed_price' => 140000,
            'status' => 'agreed',
            'completion_token_hash' => hash('sha256', 'secret-token'),
            'completion_code_hash' => hash('sha256', '123456'),
        ]);

        $serialized = $deal->toArray();
        $this->assertArrayNotHasKey('completion_token_hash', $serialized);
        $this->assertArrayNotHasKey('completion_code_hash', $serialized);
    }

    public function test_internal_cron_rejects_token_in_query_string(): void
    {
        config()->set('services.chat_purge.secret', 'super-secret-cron-token');

        $this->postJson('/api/v1/internal/chat/purge?token=super-secret-cron-token')
            ->assertForbidden();

        $this->withHeader('X-Internal-Token', 'super-secret-cron-token')
            ->postJson('/api/v1/internal/chat/purge')
            ->assertOk();
    }

    public function test_favorites_index_handles_soft_deleted_products_gracefully(): void
    {
        $seller = User::factory()->create(['status' => 'active']);
        $buyer = User::factory()->create(['status' => 'active']);
        $category = Category::create(['name' => 'Buku', 'slug' => 'buku-fav']);

        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'name' => 'Buku Lama',
            'price' => 30000,
            'status' => 'available',
            'verification_status' => 'verified',
        ]);

        Favorite::create([
            'user_id' => $buyer->id,
            'product_id' => $product->id,
        ]);

        $product->delete();

        Sanctum::actingAs($buyer);

        $this->getJson('/api/v1/me/favorites')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_product_image_media_route_supports_etag_304(): void
    {
        $seller = User::factory()->create(['status' => 'active']);
        $category = Category::create(['name' => 'Media', 'slug' => 'media-etag']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'name' => 'Kamera',
            'price' => 500000,
            'status' => 'available',
            'verification_status' => 'verified',
        ]);

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Y9ZQmcAAAAASUVORK5CYII=');
        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => '',
            'has_data' => true,
            'mime_type' => 'image/png',
            'sort_order' => 0,
        ]);
        $image->data()->create(['data' => base64_encode($png)]);

        $first = $this->get('/media/product-images/'.$image->id)->assertOk();
        $etag = $first->headers->get('ETag');
        $this->assertNotEmpty($etag);

        $this->withHeader('If-None-Match', $etag)
            ->get('/media/product-images/'.$image->id)
            ->assertStatus(304);
    }

    public function test_profile_summary_uses_consolidated_queries(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        Sanctum::actingAs($user);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->getJson('/api/v1/me/summary')->assertOk();

        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        // Sebelum optimisasi: 16+ query. Sesudah optimisasi: <= 7 query.
        $this->assertLessThanOrEqual(7, $queryCount, "Expected <= 7 queries, got {$queryCount}");
    }

    public function test_admin_dashboard_and_settings_render_cleanly(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'web')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Pengguna')
            ->assertSee('Perlu Verifikasi')
            ->assertSee('Laporan Masuk')
            ->assertSee('Tren Transaksi 7 Hari')
            ->assertSee('Komposisi Status Barang')
            ->assertSee('Status Barang Terkini')
            ->assertSee(route('admin.users.index'))
            ->assertSee(route('admin.verification.index', ['status' => 'pending']))
            ->assertSee(route('admin.reports.index', ['status' => 'pending']));

        $this->actingAs($admin, 'web')
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Moderasi Konten Otomatis')
            ->assertSee('Cara Kerja Filter')
            ->assertSee('Pilih Foto');
    }
}
