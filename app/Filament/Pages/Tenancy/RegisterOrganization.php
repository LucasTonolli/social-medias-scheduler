<?php

namespace App\Filament\Pages\Tenancy;

use App\Actions\Organizations\CreateOrganization;
use App\Models\Organization;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Tenancy\RegisterTenant;
use Illuminate\Support\Facades\DB;

class RegisterOrganization extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Registro de organização';
    }

    public function form(Form $form): Form
    {
        return parent::form($form)
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->label('Nome da organização')
                    ->placeholder('Digite o nome da sua organização')
                    ->maxLength(100),
            ]);
    }

    public function handleRegistration(array $data): Organization
    {
        return DB::transaction(function () use ($data) {
            $organization = Organization::create($data);
            $organization->users()->attach(auth()->user(), ['is_admin' => true]);
            return $organization;
        });
    }
}
