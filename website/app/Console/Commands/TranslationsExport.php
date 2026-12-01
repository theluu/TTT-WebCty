<?php

namespace App\Console\Commands;

use App\Support\TranslationBundle;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('app:translations:export {locale} {--scope=site : site|posts} {--out= : JSON file}')]
#[Description('Export texts that are missing in a locale (key => source text) for translation')]
class TranslationsExport extends Command
{
    public function handle(): int
    {
        $data = TranslationBundle::export($this->argument('locale'), $this->option('scope'));
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->option('out') ? File::put($this->option('out'), $json) : $this->line($json);
        $this->info(count($data).' texts missing in '.$this->argument('locale'));

        return self::SUCCESS;
    }
}
