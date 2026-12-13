<?php

declare(strict_types=1);

use App\Models\Proposal;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Storage;

$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';

Dotenv\Dotenv::createMutable($root, '.env.e2e')->load();

$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! app()->environment('e2e') || config('database.default') !== 'sqlite') {
    fwrite(STDERR, "ABORT: Cleanup E2E hanya boleh dijalankan pada APP_ENV=e2e dengan SQLite.\n");
    exit(1);
}

$proposals = Proposal::query()
    ->where('judul', 'Sistem Monitoring Otomatis Playwright')
    ->get();

foreach ($proposals as $proposal) {
    if (! empty($proposal->file_path) && Storage::disk('local')->exists($proposal->file_path)) {
        Storage::disk('local')->delete($proposal->file_path);
    }

    $proposal->delete();
}

echo 'E2E proposal cleanup completed: '.$proposals->count()." record(s) removed.\n";
