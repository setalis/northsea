<?php

use App\Models\Entry;
use Illuminate\Support\Facades\Route;

Route::redirect('/admin/entries', '/admin/pages');
Route::get('/sitemap.xml', function () {
    $xml = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (Entry::visible()->get() as $row) {
        $xml .= '<url><loc>'.e(url($row->link())).'</loc></url>';
    }

    return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
});
Route::get('/{slug?}', function (string $slug = '') {
    $ru = $slug === 'ru' || str_starts_with($slug, 'ru/');
    $prefix = $ru ? '/ru' : '';
    $path = substr($slug, strlen($prefix)) ?: 'home';
    if (! $ru) {
        $path = $slug ?: 'home';
    }
    $base = Entry::visible()->where('locale', $ru ? 'ru' : 'uk');
    $q = trim(request()->string('q')->limit(100, '')->value());
    $grade = request()->string('grade')->value();
    $source = request()->boolean('preview') && auth()->user()?->is_admin ? Entry::where('locale', $ru ? 'ru' : 'uk') : clone $base;
    $page = $path === 'search' ? null : $source->where('path', $path)->firstOrFail();
    $items = null;
    $grades = [];
    if (! $page || $page->type === 'category') {
        $list = clone $base;
        if ($page) {
            $list->where('type', 'product')->where('category_id', $page->id);
            $grades = (clone $list)->whereNotNull('grade')->distinct()->pluck('grade')->all();
            sort($grades, SORT_NATURAL);
            if (in_array($grade, $grades, true)) {
                $list->where('grade', $grade);
            }
        }
        if ($q !== '') {
            $list->where(fn ($query) => $query->where('title', 'like', "%$q%")->orWhere('description', 'like', "%$q%")->orWhere('body', 'like', "%$q%")->orWhere('technical', 'like', "%$q%")->orWhere('blocks', 'like', "%$q%"));
        }
        $items = $list->ordered()->paginate(16)->withQueryString();
    }
    $feed = fn ($kind, $limit) => (clone $base)->where('type', $kind)->ordered()->limit($limit)->get();

    return view('site', compact('ru', 'prefix', 'path', 'page', 'items', 'q', 'grade', 'grades', 'feed'));
})->where('slug', '(?!admin(?:/|$)|livewire(?:/|$)).*');
