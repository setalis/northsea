<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['blocks' => 'array', 'published_at' => 'datetime'];

    const MODELS = ['page' => Page::class, 'category' => Category::class, 'product' => Product::class, 'article' => Article::class, 'news' => News::class, 'sport' => Sport::class];

    public static function split(array $data): array
    {
        $kind = $data['type'];
        unset($data['type']);
        if ($kind !== 'product') {
            unset($data['buy']);
        }
        if ($kind === 'page') {
            return $data;
        }
        $body = '';
        foreach ($data['blocks'] ?? [] as $block) {
            $d = $block['data'];
            if ($d['hidden'] ?? false) {
                continue;
            }
            $body .= $d['body'] ?? ('<p>'.e($d['text'] ?? '').'</p>');
        }
        unset($data['blocks']);
        if ($kind === 'product') {
            $data['category_id'] = Category::where('locale', $data['locale'])->where('path', dirname($data['path']))->firstOrFail()->id;
            preg_match('/\d+W-\d+/i', $data['title'], $match);
            $data['grade'] = $match[0] ?? null;
            preg_match('~href="([^"]+\.pdf)"~i', $body, $pdf);
            $data['tds'] = $pdf[1] ?? null;
            $sections = preg_split('~(?=<h3>\s*(?:Характерист|Фізико|Физико|Техніч|Технич))~iu', $body, 2);
            $body = $sections[0];
            $data['technical'] = $sections[1] ?? null;
        }
        $data['body'] = $body;

        return $data;
    }

    const TYPES = ['page' => 'Страницы', 'category' => 'Категории', 'product' => 'Товары', 'article' => 'Статьи', 'news' => 'Новости', 'sport' => 'Автоспорт'];

    public function link(): string
    {
        return ($this->locale === 'ru' ? '/ru' : '').'/'.($this->path === 'home' ? '' : $this->path);
    }

    public function cover(): ?string
    {
        return $this->upload ? '/storage/'.$this->upload : $this->image;
    }

    public function scopeVisible($query)
    {
        return $query->where('published_at', '<=', now());
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position')->latest('published_at')->orderBy('id');
    }
}
