<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Page;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_urls_are_root_relative_for_storage_paths(): void
    {
        $this->assertSame(
            '/storage/destinations/example.jpg',
            Media::url('destinations/example.jpg'),
        );

        $this->assertSame(
            '/storage/destinations/badges/badge.png',
            Media::url('/storage/destinations/badges/badge.png'),
        );

        $this->assertSame(
            'https://cdn.example/file.jpg',
            Media::url('https://cdn.example/file.jpg'),
        );
    }

    public function test_destinations_page_renders_published_cards_with_storage_urls(): void
    {
        Page::query()->create([
            'title' => 'Направления',
            'slug' => 'destinations',
            'content' => [
                'eyebrow' => 'Направления',
                'heading' => 'Выберите направление',
                'lede' => 'Тест',
            ],
            'is_published' => true,
        ]);

        Destination::query()->create([
            'name' => 'Barcelona',
            'slug' => 'barcelona-test',
            'title' => 'Barcelona',
            'content' => 'Text',
            'image' => 'destinations/barcelona.jpg',
            'image_alt' => 'Barcelona',
            'badge' => 'destinations/badges/barcelona.png',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $html = $this->get('/destinations')->assertOk()->getContent();

        $this->assertStringContainsString('/storage/destinations/barcelona.jpg', $html);
        $this->assertStringContainsString('/storage/destinations/badges/barcelona.png', $html);
        $this->assertStringContainsString('Barcelona', $html);
    }
}
