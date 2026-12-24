<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class HomeDesignSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Page::wherePath('home')->get() as $page) {
            $t = fn ($ua, $ru) => $page->locale === 'ru' ? $ru : $ua;
            $blocks = $page->blocks ?? [];
            if (array_intersect(['factory', 'numbers', 'racing', 'brands', 'approvals'], array_column($blocks, 'type'))) {
                continue;
            }
            $make = fn ($type, $data = []) => compact('type', 'data');
            $next = [];
            foreach ($blocks as $block) {
                if ($block['type'] === 'hero' && ! isset($block['data']['slides'])) {
                    $block['data']['autoplay'] = true;
                    $block['data']['slides'] = [
                        ['scene' => 'oils', 'heading' => $t('Олива для вашого авто', 'Масло для вашего авто'), 'text' => $t('Виберіть марку, модель і двигун, щоб знайти рекомендовані оливи.', 'Выберите марку, модель и двигатель, чтобы найти рекомендованные масла.'), 'target' => 'advisor', 'label' => $t('Підібрати оливу', 'Подобрать масло')],
                        ['scene' => 'plant', 'heading' => $t('Виробництво в Дордрехті', 'Производство в Дордрехте'), 'text' => $t('Як створюють мастильні матеріали North Sea Lubricants у Нідерландах.', 'Как создают смазочные материалы North Sea Lubricants в Нидерландах.'), 'target' => 'about', 'label' => $t('Про виробництво', 'О производстве')]];
                }
                $next[] = $block;
                $kind = $block['data']['kind'] ?? null;
                if ($kind === 'category') {
                    $next[] = $make('factory', ['heading' => $t('Від заводу в Нідерландах до вашого двигуна', 'С завода в Нидерландах до вашего двигателя'), 'text' => $t('У Дордрехті, де зустрічаються водні шляхи Рейну й Маасу, виробляють оливи North Sea Lubricants. В Україні їх постачає компанія «Т.І.Г.».', 'В Дордрехте, где встречаются водные пути Рейна и Мааса, производят масла North Sea Lubricants. В Украину их поставляет компания «Т.И.Г.».')]);
                    $next[] = $make('numbers');
                }
                if ($kind === 'product') {
                    $next[] = $make('brands', ['lines' => 'Wave Power, Tidal Power, Gear Power, Sport Power']);
                    $next[] = $make('approvals', ['heading' => $t('Що підходить вашому авто?', 'Что подходит вашему авто?'), 'text' => $t('Підберіть оливу за моделлю або перевірте допуски виробника в сертифікатах.', 'Подберите масло по модели или проверьте допуски производителя в сертификатах.')]);
                    $next[] = $make('racing', ['heading' => $t('North Sea на трасі', 'North Sea на трассе'), 'text' => $t('Команди, пілоти й репортажі з перегонів.', 'Команды, пилоты и репортажи с гонок.')]);
                }
            }
            $page->update(['blocks' => $next]);
        }
    }
}
