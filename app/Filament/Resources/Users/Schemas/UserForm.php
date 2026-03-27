<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Forms\Components\EImzo;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                EImzo::make('pkcs7')
                    ->columnSpanFull()
            ]);
    }
}
