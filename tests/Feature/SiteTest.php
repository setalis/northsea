<?php

namespace Tests\Feature;

use App\Filament\Resources\CreateNews;
use App\Filament\Resources\EditPage;
use App\Models\Entry;
use App\Models\News;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_and_translations(): void
    {
        $this->seed();
        $this->seed();
        $this->assertDatabaseCount('entries', 372);
        $this->get('/')->assertOk()->assertSee('Моторні оливи');
        $this->get('/ru')->assertOk()->assertSee('Моторные масла');
        $this->get('/product/passenger-car-motor-oil?grade=5W-30')->assertOk()->assertSee('WAVE POWER EXCELLENCE 5W-30');
        $this->get('/product/passenger-car-motor-oil/wave-power-excellence-5w-30')->assertOk()->assertSee('75100.pdf')->assertSee('ASTM');
        $this->get('/certificates')->assertOk()->assertSee('bmw.pdf');
        $this->get('/search?q=excellence')->assertOk()->assertSee('WAVE POWER EXCELLENCE');
        $this->get('/sitemap.xml')->assertOk()->assertSee('autosport');
    }

    public function test_editor_preserves_home_sections_and_slides(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $page = Page::wherePath('home')->whereLocale('uk')->firstOrFail();
        $types = array_column($page->blocks, 'type');
        $this->assertContains('racing', $types);
        Livewire::test(EditPage::class, ['record' => $page->id])->call('save')->assertHasNoFormErrors();
        $this->assertSame($types, array_column($page->refresh()->blocks, 'type'));
        $this->assertCount(2, $page->blocks[0]['data']['slides']);
        $this->get('/')->assertOk()->assertSee('MOTORSPORT')->assertSee('Виробництво в Дордрехті');
    }

    public function test_publication(): void
    {
        $entry = News::create(['path' => 'news/demo', 'title' => 'Demo', 'locale' => 'uk', 'body' => 'Body']);
        $this->get('/news/demo')->assertNotFound();
        $entry->update(['published_at' => now()->addDay()]);
        $this->get('/news/demo')->assertNotFound();
        $this->travel(2)->days();
        $this->get('/news/demo')->assertOk()->assertSee('Body');
    }

    public function test_admin(): void
    {
        $this->get('/admin/login')->assertOk();
        $this->get('/admin/pages')->assertRedirect();
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user)->get('/admin/pages')->assertOk();
        $this->seed();
        foreach (Entry::MODELS as $kind => $model) {
            $url = '/admin/'.(new $model)->getTable();
            $this->get($url)->assertOk();
            $this->get($url.'/create')->assertOk();
            $edit = $this->get($url.'/'.$model::first()->id.'/edit')->assertOk();
            if ($kind !== 'page') {
                $edit->assertDontSee('Конструктор страницы');
            }
        }
        Livewire::test(CreateNews::class)
            ->fillForm([
                'path' => 'news/editor-test', 'title' => 'Editor test', 'locale' => 'uk',
                'published_at' => now()->subDay()->format('Y-m-d H:i:s'),
                'body' => '<p>Published by Filament</p>',
            ])->call('create')->assertHasNoFormErrors();
        $this->get('/news/editor-test')->assertOk()->assertSee('Published by Filament');
    }
}
