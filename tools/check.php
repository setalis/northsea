<?php

use App\Models\Entry;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
$links = Entry::visible()->get()->map->link()->all();
$links[] = '/search?q=5W';
$links[] = '/admin/login';
$links[] = '/sitemap.xml';
$errors = [];
foreach ($links as $link) {
    $request = Request::create($link);
    $response = $kernel->handle($request);
    if ($response->getStatusCode() !== 200) {
        $errors[] = $link;
    }
    $kernel->terminate($request, $response);
    if (count($errors) > 5) {
        break;
    }
}
echo count($links).' routes, failures: '.json_encode($errors);
exit($errors ? 1 : 0);
