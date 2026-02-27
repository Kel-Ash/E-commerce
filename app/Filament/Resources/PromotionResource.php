<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PromotionResource\Pages;
use App\Filament\Resources\PromotionResource\RelationManagers;
use App\Models\Promotion;
use App\Models\Categories;
use App\Models\Brands;
use App\Models\Products;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PromotionResource extends Resource
{
    protected static ?string $model = Promotion::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Marketing';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Promotion Details')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    
                    Forms\Components\Textarea::make('description')
                        ->maxLength(65535)
                        ->columnSpanFull(),
                    
                    Forms\Components\Select::make('type')
                        ->required()
                        ->options([
                            'percentage' => 'Percentage (%)',
                            'fixed' => 'Fixed Amount',
                        ])
                        ->default('percentage')
                        ->reactive(),
                    
                    Forms\Components\TextInput::make('value')
                        ->required()
                        ->numeric()
                        ->suffix(fn ($get) => $get('type') === 'percentage' ? '%' : 'GHS')
                        ->minValue(0)
                        ->maxValue(fn ($get) => $get('type') === 'percentage' ? 100 : null),
                ])->columns(2),

                Forms\Components\Section::make('Date Range')->schema([
                    Forms\Components\DatePicker::make('start_date')
                        ->required()
                        ->default(now()),
                    
                    Forms\Components\DatePicker::make('end_date')
                        ->required()
                        ->after('start_date'),
                    
                    Forms\Components\Toggle::make('is_active')
                        ->required()
                        ->default(true),
                ])->columns(3),

                Forms\Components\Section::make('Application Rules')->schema([
                    Forms\Components\Select::make('applies_to')
                        ->required()
                        ->options([
                            'all' => 'All Products',
                            'categories' => 'Specific Categories',
                            'brands' => 'Specific Brands',
                            'products' => 'Specific Products',
                        ])
                        ->default('all')
                        ->reactive()
                        ->columnSpanFull(),
                    
                    Forms\Components\Select::make('applicable_ids')
                        ->label(fn ($get) => match($get('applies_to')) {
                            'categories' => 'Select Categories',
                            'brands' => 'Select Brands',
                            'products' => 'Select Products',
                            default => 'Select Items',
                        })
                        ->multiple()
                        ->searchable()
                        ->options(fn ($get) => match($get('applies_to')) {
                            'categories' => Categories::pluck('name', 'id'),
                            'brands' => Brands::pluck('name', 'id'),
                            'products' => Products::pluck('name', 'id'),
                            default => [],
                        })
                        ->visible(fn ($get) => in_array($get('applies_to'), ['categories', 'brands', 'products']))
                        ->columnSpanFull(),
                ])->columns(1),

                Forms\Components\Section::make('Limits & Restrictions')->schema([
                    Forms\Components\TextInput::make('min_purchase_amount')
                        ->numeric()
                        ->prefix('GHS')
                        ->helperText('Minimum order amount required to use this promotion'),
                    
                    Forms\Components\TextInput::make('max_discount_amount')
                        ->numeric()
                        ->prefix('GHS')
                        ->helperText('Maximum discount amount (for percentage discounts)'),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('type')
                    ->colors([
                        'success' => 'percentage',
                        'info' => 'fixed',
                    ])
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                
                Tables\Columns\TextColumn::make('value')
                    ->formatStateUsing(fn ($record) => $record->type === 'percentage' ? "{$record->value}%" : "GHS {$record->value}")
                    ->label('Discount'),
                
                Tables\Columns\TextColumn::make('applies_to')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst(str_replace('_', ' ', $state))),
                
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'percentage' => 'Percentage',
                        'fixed' => 'Fixed Amount',
                    ]),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
                
                Tables\Filters\Filter::make('currently_active')
                    ->label('Currently Running')
                    ->query(fn (Builder $query): Builder => 
                        $query->where('is_active', true)
                            ->where('start_date', '<=', now())
                            ->where('end_date', '>=', now())
                    ),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPromotions::route('/'),
            'create' => Pages\CreatePromotion::route('/create'),
            'edit' => Pages\EditPromotion::route('/{record}/edit'),
        ];
    }
}
