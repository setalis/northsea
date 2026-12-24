<?php

use App\Models\Entry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $select = [];
        foreach (Entry::MODELS as $kind => $model) {
            $name = (new $model)->getTable();
            Schema::create($name, function (Blueprint $t) use ($kind) {
                $t->id();
                $t->string('locale', 2);
                $t->string('path');
                $t->unique(['locale', 'path']);
                $t->string('title', 500);
                $t->text('description')->nullable();
                $t->string('image')->nullable();
                $t->string('upload')->nullable();
                if ($kind === 'page') {
                    $t->json('blocks')->nullable();
                } else {
                    $t->longText('body')->nullable();
                }
                if ($kind === 'product') {
                    $t->foreignId('category_id')->constrained()->restrictOnDelete();
                    $t->string('buy')->nullable();
                    $t->string('grade')->nullable();
                    $t->string('tds')->nullable();
                    $t->longText('technical')->nullable();
                }
                $t->timestamp('published_at')->nullable()->index();
                $t->integer('position')->default(100);
                $t->timestamps();
            });
            foreach (DB::table('entries')->where('type', $kind)->get() as $row) {
                $data = (array) $row;
                $data['blocks'] = json_decode($row->blocks ?? '[]', true);
                $model::create(Entry::split($data));
            }
            $content = $kind === 'page' ? 'blocks,NULL as body' : 'NULL as blocks,body';
            $extra = $kind === 'product' ? 'category_id,buy,grade,tds,technical' : 'NULL as category_id,NULL as buy,NULL as grade,NULL as tds,NULL as technical';
            $select[] = "SELECT id,locale,path,title,description,image,upload,published_at,position,created_at,updated_at,'$kind' as type,$content,$extra FROM $name";
        }
        Schema::drop('entries');
        DB::statement('CREATE VIEW entries AS '.implode(' UNION ALL ', $select));
    }

    public function down(): void
    {
        $rows = Entry::all();
        DB::statement('DROP VIEW entries');
        Schema::create('entries', function (Blueprint $t) {
            $t->id();
            $t->string('locale', 2);
            $t->string('type');
            $t->string('path');
            $t->unique(['locale', 'path']);
            $t->string('title', 500);
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->string('upload')->nullable();
            $t->string('buy')->nullable();
            $t->json('blocks')->nullable();
            $t->timestamp('published_at')->nullable();
            $t->integer('position')->default(100);
            $t->timestamps();
        });
        foreach ($rows as $row) {
            $data = $row->only(['locale', 'type', 'path', 'title', 'description', 'image', 'upload', 'buy', 'published_at', 'position', 'created_at', 'updated_at']);
            $data['blocks'] = json_encode($row->blocks ?? [['type' => 'html', 'data' => ['body' => $row->body.$row->technical]]]);
            DB::table('entries')->insert($data);
        }
        foreach (array_reverse(Entry::MODELS) as $model) {
            Schema::drop((new $model)->getTable());
        }
    }
};
