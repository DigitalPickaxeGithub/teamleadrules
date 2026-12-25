<?php

namespace App\Console\Commands;

use App\Models\Rule;
use Illuminate\Console\Command;

class ExportRulesJson extends Command
{
    protected $signature = 'rules:export';
    protected $description = 'Export all rules with titles and field notes as formatted JSON';

    public function handle(): int
    {
        $rules = Rule::orderBy('number')->get([
            'rule_number',
            'title',
            'body',
            'field_note',
            'field_note_label',
            'department',
            'photo_path',
        ]);

        $this->line($rules->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}