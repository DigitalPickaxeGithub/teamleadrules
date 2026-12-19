<?php

namespace App\Filament\Resources\Rules\Schemas;

use App\Models\Rule;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('rule_number')
                    ->label('Policy Number')
                    ->required()
                    ->numeric()
                    ->unique(ignoreRecord: true)
                    ->default(fn () => (Rule::max('rule_number') ?? 0) + 1),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                TextInput::make('department')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g., Produce, Dairy / Frozen'),

                Toggle::make('is_published')
                    ->label('Published')
                    ->default(true)
                    ->inline(false),

                Textarea::make('body')
                    ->label('Rule Text')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('field_note_label')
                    ->label('Field Note Label')
                    ->default('Field Note')
                    ->maxLength(255),

                TextInput::make('field_note')
                    ->label('Field Note (Easter Egg)')
                    ->maxLength(255),

                FileUpload::make('photo_path')
                    ->label('Field Evidence Photo')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('rules')
                    ->visibility('public')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
