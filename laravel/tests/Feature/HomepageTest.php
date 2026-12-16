<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_keeps_banner_and_categories_and_links_shop_now_to_latest_products(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<section class="banner">', false)
            ->assertSeeText('WANITA')
            ->assertSeeText('Produk Terbaru')
            ->assertSeeText('Produk Terlaris')
            ->assertSee('href="#produk-terbaru"', false);
    }

    public function test_homepage_shows_empty_states_when_approval_and_sales_data_are_unavailable(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSeeText('Produk yang sudah disetujui Admin akan ditampilkan di sini.')
            ->assertSeeText('Daftar ini menunggu data transaksi berhasil.')
            ->assertDontSee('class="product-card"', false);
    }
}
