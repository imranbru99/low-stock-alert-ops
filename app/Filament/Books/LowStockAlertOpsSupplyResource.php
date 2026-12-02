<?php

namespace App\Filament\Books;

use App\Filament\Books\LowStockAlertOpsSupplyResource\Pages;
use App\Models\LowStockAlertOpsSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LowStockAlertOpsSupplyResource extends Resource
{
    protected static ?string $model = LowStockAlertOpsSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Low Stock Alert';

    protected static ?string $modelLabel = 'Suppliers · Low Stock Alert';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('supplier_name')->label('Supplier')->required()->maxLength(180),
                Forms\Components\TextInput::make('item_name')->label('Item')->required()->maxLength(180),
                Forms\Components\TextInput::make('lead_days')->label('Lead days')->numeric(),
                Forms\Components\DatePicker::make('next_delivery')->label('Next delivery'),
                Forms\Components\DatePicker::make('contract_until')->label('Contract until'),
                Forms\Components\Textarea::make('supply_note')->label('Supply note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier_name')->label('Supplier')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('item_name')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lead_days')->label('Lead days')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_delivery')->label('Next delivery')->date()->sortable(),
                Tables\Columns\TextColumn::make('contract_until')->label('Contract until')->date()->sortable(),
                Tables\Columns\TextColumn::make('supply_note')->label('Supply note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
