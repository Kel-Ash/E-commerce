<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CouponResource\Pages;
use App\Filament\Resources\CouponResource\RelationManagers;
use App\Models\Coupon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'Marketing';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Coupon Information')->schema([
                    Forms\Components\TextInput::make('code')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255)
                        ->helperText('Code will be converted to uppercase')
                        ->columnSpan(1),
                    
                    Forms\Components\Textarea::make('description')
                        ->maxLength(65535)
                        ->columnSpanFull(),
                ])->columns(1),

                Forms\Components\Section::make('Discount Details')->schema([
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

                Forms\Components\Section::make('Validity Period')->schema([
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

                Forms\Components\Section::make('Usage Limits')->schema([
                    Forms\Components\TextInput::make('usage_limit')
                        ->numeric()
                        ->helperText('Total times this coupon can be used (leave empty for unlimited)'),
                    
                    Forms\Components\TextInput::make('per_user_limit')
                        ->numeric()
                        ->helperText('Times each user can use this coupon (leave empty for unlimited)'),
                    
                    Forms\Components\TextInput::make('usage_count')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated()
                        ->helperText('Current usage count'),
                ])->columns(3),

                Forms\Components\Section::make('Restrictions')->schema([
                    Forms\Components\TextInput::make('min_purchase_amount')
                        ->numeric()
                        ->prefix('GHS')
                        ->helperText('Minimum order amount to use this coupon'),
                    
                    Forms\Components\TextInput::make('max_discount_amount')
                        ->numeric()
                        ->prefix('GHS')
                        ->helperText('Maximum discount amount (for percentage coupons)'),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->badge()
                    ->color('success'),
                
                Tables\Columns\TextColumn::make('description')
                    ->limit(40)
                    ->searchable(),
                
                Tables\Columns\BadgeColumn::make('type')
                    ->colors([
                        'success' => 'percentage',
                        'info' => 'fixed',
                    ])
                    ->formatStateUsing(fn ($state) => ucfirst($state)),
                
                Tables\Columns\TextColumn::make('value')
                    ->formatStateUsing(fn ($record) => $record->type === 'percentage' ? "{$record->value}%" : "GHS {$record->value}")
                    ->label('Discount'),
                
                Tables\Columns\TextColumn::make('usage')
                    ->label('Usage')
                    ->getStateUsing(function ($record) {
                        $limit = $record->usage_limit ?? 'unlimited';
                        return "{$record->usage_count} / {$limit}";
                    }),
                
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                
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
                
                Tables\Filters\Filter::make('currently_valid')
                    ->label('Currently Valid')
                    ->query(fn (Builder $query): Builder => 
                        $query->where('is_active', true)
                            ->where('start_date', '<=', now())
                            ->where('end_date', '>=', now())
                            ->where(function($q) {
                                $q->whereNull('usage_limit')
                                  ->orWhereRaw('usage_count < usage_limit');
                            })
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
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }
}
