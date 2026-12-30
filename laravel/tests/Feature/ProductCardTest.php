<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductCardTest extends TestCase
{
    public function test_product_card_renders_complete_product_data(): void
    {
        $html = $this->renderProductCard($this->makeProduct());

        $this->assertStringContainsString('class="card h-100 border-0 shadow-sm product-card"', $html);
        $this->assertStringContainsString('Blus Cempaka', $html);
        $this->assertStringContainsString('Wanita', $html);
        $this->assertStringContainsString('Rp 12.500', $html);
    }

    public function test_product_name_is_displayed(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'nama_produk' => 'Blus Melati',
        ]));

        $this->assertStringContainsString('Blus Melati', $html);
    }

    public function test_product_category_is_displayed(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'kategori' => 'Aksesoris',
        ]));

        $this->assertStringContainsString('Aksesoris', $html);
    }

    public function test_price_is_rendered_in_rupiah_format(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'harga' => 12345.67,
        ]));

        $this->assertStringContainsString('Rp 12.346', $html);
    }

    public function test_empty_image_uses_the_fallback_url(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'gambar' => '',
        ]));
        $expectedFallbackUrl = e(asset('images/demo/placeholder-product.svg'));

        $this->assertStringContainsString(
            'src="' . $expectedFallbackUrl . '"',
            $html
        );
    }

    public function test_image_path_uses_storage_url_and_has_error_fallback(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'gambar' => 'produk/blus-cempaka.jpg',
        ]));
        $expectedImageUrl = e(asset('storage/produk/blus-cempaka.jpg'));
        $expectedFallbackUrl = e(asset('images/demo/placeholder-product.svg'));

        $this->assertStringContainsString('src="' . $expectedImageUrl . '"', $html);
        $this->assertStringContainsString('this.onerror=null;', $html);
        $this->assertStringContainsString($expectedFallbackUrl, $html);
    }

    public function test_out_of_stock_badge_is_shown_when_stock_is_zero(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'stok' => 0,
        ]));

        $this->assertStringContainsString('>Habis</span>', $html);
    }

    public function test_out_of_stock_badge_is_shown_when_stock_is_negative(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'stok' => -1,
        ]));

        $this->assertStringContainsString('>Habis</span>', $html);
    }

    public function test_out_of_stock_badge_is_hidden_when_stock_is_positive(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'stok' => 1,
        ]));

        $this->assertStringNotContainsString('>Habis</span>', $html);
    }

    public function test_product_text_containing_html_is_escaped(): void
    {
        $html = $this->renderProductCard($this->makeProduct([
            'nama_produk' => '<strong>Blus</strong>',
            'kategori' => '<em>Wanita</em>',
        ]));

        $this->assertStringContainsString('&lt;strong&gt;Blus&lt;/strong&gt;', $html);
        $this->assertStringContainsString('&lt;em&gt;Wanita&lt;/em&gt;', $html);
        $this->assertStringNotContainsString('<strong>Blus</strong>', $html);
        $this->assertStringNotContainsString('<em>Wanita</em>', $html);
    }

    private function makeProduct(array $attributes = []): object
    {
        return (object) array_merge([
            'id_produk' => 1,
            'gambar' => 'produk/blus-cempaka.jpg',
            'nama_produk' => 'Blus Cempaka',
            'kategori' => 'Wanita',
            'ukuran' => 'M',
            'harga' => 12500,
            'stok' => 5,
            'penjual' => (object) ['nama_toko' => 'Toko Resmi'],
        ], $attributes);
    }

    private function renderProductCard(object $produk): string
    {
        return view('components.product-card', compact('produk'))->render();
    }
}
