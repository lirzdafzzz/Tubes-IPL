<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    public function test_first_page_disables_previous_and_links_to_next_page(): void
    {
        $html = $this->renderPaginator($this->makePaginator(range(1, 10), 50, 1));

        $this->assertStringContainsString('<span class="page-link">Sebelumnya</span>', $html);
        $this->assertStringContainsString('href="/products?page=2"', $html);
        $this->assertMatchesRegularExpression(
            '/<li class="page-item active" aria-current="page">\s*<span class="page-link">1<\/span>\s*<\/li>/',
            $html
        );
    }

    public function test_middle_page_links_to_previous_and_next_pages(): void
    {
        $html = $this->renderPaginator($this->makePaginator(range(21, 30), 50, 3));

        $this->assertStringContainsString('href="/products?page=2"', $html);
        $this->assertStringContainsString('href="/products?page=4"', $html);
    }

    public function test_last_page_disables_next_and_links_to_previous_page(): void
    {
        $html = $this->renderPaginator($this->makePaginator(range(41, 50), 50, 5));

        $this->assertStringContainsString('href="/products?page=4"', $html);
        $this->assertStringContainsString('<span class="page-link">Selanjutnya</span>', $html);
    }

    public function test_empty_data_does_not_render_pagination(): void
    {
        $html = $this->renderPaginator($this->makePaginator([], 0, 1));

        $this->assertStringNotContainsString('<nav', $html);
    }

    public function test_single_page_does_not_render_pagination(): void
    {
        $html = $this->renderPaginator($this->makePaginator([1], 1, 1));

        $this->assertStringNotContainsString('<nav', $html);
    }

    public function test_search_and_category_query_parameters_are_kept_in_page_urls(): void
    {
        $paginator = $this->makePaginator(range(21, 30), 50, 3)
            ->appends([
                'q' => 'jaket',
                'kategori' => 'Wanita',
            ]);
        $html = $this->renderPaginator($paginator);

        $this->assertStringContainsString(
            'href="/products?q=jaket&amp;kategori=Wanita&amp;page=2"',
            $html
        );
        $this->assertStringContainsString(
            'href="/products?q=jaket&amp;kategori=Wanita&amp;page=4"',
            $html
        );
    }

    public function test_active_page_has_aria_current_and_is_not_a_link(): void
    {
        $html = $this->renderPaginator($this->makePaginator(range(21, 30), 50, 3));

        $this->assertMatchesRegularExpression(
            '/<li class="page-item active" aria-current="page">\s*<span class="page-link">3<\/span>\s*<\/li>/',
            $html
        );
        $this->assertDoesNotMatchRegularExpression('/<a\b[^>]*>\s*3\s*<\/a>/', $html);
    }

    private function makePaginator(array $items, int $total, int $currentPage): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $items,
            $total,
            10,
            $currentPage,
            ['path' => '/products']
        );
    }

    private function renderPaginator(LengthAwarePaginator $paginator): string
    {
        $elements = $paginator->links()->getData()['elements'];

        return view('components.pagination', compact('paginator', 'elements'))->render();
    }
}
