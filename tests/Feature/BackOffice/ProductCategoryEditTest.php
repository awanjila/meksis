<?php

namespace Tests\Feature\BackOffice;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCategoryEditTest extends TestCase
{
    use RefreshDatabase;

    private function category(): Category
    {
        return Category::create([
            'category_name' => 'Water Tanks',
            'meta_title' => 'Water Tanks',
            'slug' => 'water-tanks',
        ]);
    }

    public function test_an_admin_can_open_the_category_edit_page(): void
    {
        $category = $this->category();

        $this->actingAs(User::factory()->create())
            ->get(route('edit.category', $category->id))
            ->assertOk()
            ->assertSee('Water Tanks');
    }

    public function test_renaming_a_product_updates_its_slug(): void
    {
        $category = $this->category();
        $product = Product::create([
            'product_name' => 'Old Name',
            'meta_title' => 'Old Name',
            'meta_description' => 'Old',
            'slug' => 'old-name',
            'category_id' => $category->id,
            'brand_id' => 1,
            'supplier_id' => 1,
            'product_code' => 'MEK001',
            'selling_price' => '45000',
            'product_store' => '5',
            'product_description' => 'Description',
            'product_features' => 'Features',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('product.update'), [
                'id' => $product->id,
                'product_name' => 'Emily Carpenter',
                'category_id' => $category->id,
                'product_code' => 'MEK001',
                'buying_price' => '30000',
                'selling_price' => '45000',
                'meta_title' => 'Emily Carpenter',
                'meta_description' => 'Emily Carpenter',
                'product_store' => '5',
                'product_description' => 'Description',
                'product_features' => 'Features',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'product_name' => 'Emily Carpenter',
            'slug' => 'emily-carpenter',
        ]);
    }
}
