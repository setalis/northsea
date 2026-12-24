<?php

namespace Database\Seeders;

use App\Models\Entry;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $date = now();
        foreach (json_decode(file_get_contents(__DIR__.'/content.json'), true, flags: JSON_THROW_ON_ERROR) as $item) {
            if (isset($item['buy']) && strtolower(basename($item['buy'])) !== strtolower(basename($item['path']))) {
                $item['buy'] = null;
            }
            if (str_ends_with($item['path'], 'wave-power-excellence-5w-30') || str_ends_with($item['path'], 'gear-power-to-4-30')) {
                $item['position'] = 1;
            }
            Entry::MODELS[$item['type']]::firstOrCreate(['path' => $item['path'], 'locale' => $item['locale']], Entry::split($item) + ['published_at' => $date]);
        }
        $this->call(HomeDesignSeeder::class);
    }
}
