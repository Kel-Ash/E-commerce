<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductsResource\Pages;
use App\Filament\Resources\ProductsResource\RelationManagers;
use App\Models\Products;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;
use Filament\Forms\Set;



class ProductsResource extends Resource
{
    protected static ?string $model = Products::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort  = 3;

    protected static ?string $recordTitleAttribute = 'name';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()->schema([
                   Forms\Components\Section::make('Product Information')->schema([
                       Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxlength(255)
                            ->live(onBlur:true)
                            ->afterStateUpdated(function(string $operation, $state, Set $set ){
                                if($operation !== 'create'){
                                    return;
                                } 
                                $set('slug', Str::slug($state));
                            }),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxlength(255)
                            ->disabled()
                            ->dehydrated()
                            ->unique(Products::class, 'slug', ignoreRecord:true),

                        Forms\Components\MarkdownEditor::make('description')
                            ->columnSpanFull()
                            ->fileAttachmentsDirectory('products')
                    ])->columns(2),

                   Forms\Components\Section::make ('Image')->schema([
                    Forms\Components\FileUpload::make('image')
                    ->multiple()
                    ->directory('products')
                    ->maxFiles(5)
                    ->reorderable()
                   ])
                ])->columnSpan(2),

                Forms\Components\Group::make()->schema([
                 Forms\Components\Section::make('Price')->schema([

                    Forms\Components\TextInput::make('price')
                     ->numeric()
                     ->required()
                     ->prefix('GH₵')
                     ->label('Original Price')
                     ->helperText('The original price (will show with strikethrough)')
                     ->columnSpanFull(),

                    Forms\Components\TextInput::make('discount_percentage')
                     ->numeric()
                     ->suffix('%')
                     ->label('Discount Percentage')
                     ->helperText('e.g., 20 for 20% off')
                     ->minValue(0)
                     ->maxValue(100)
                     ->reactive()
                     ->afterStateUpdated(function ($state, $get, $set) {
                         $price = $get('price');
                         if ($price && $state) {
                             $discount = ($price * $state) / 100;
                             $salePrice = $price - $discount;
                             $set('sale_price', round($salePrice, 2));
                         }
                     })
                     ->columnSpanFull(),

                    Forms\Components\TextInput::make('sale_price')
                     ->numeric()
                     ->prefix('GH₵')
                     ->label('New Selling Price (After Discount)')
                     ->helperText('Auto-calculated - this is what customers will pay')
                     ->disabled()
                     ->dehydrated()
                     ->columnSpanFull(),

                    Forms\Components\DatePicker::make('sale_start_date')
                     ->label('Sale Start Date'),

                    Forms\Components\DatePicker::make('sale_end_date')
                     ->label('Sale End Date')
                     ->after('sale_start_date'),
                 ])->columns(2),
                 
                Forms\Components\Section::make('Associations')->schema([
                     Forms\Components\Select::make('categories_id')
                     ->required()
                     ->searchable()
                     ->preload()
                     ->relationship('categories', 'name'),

                     Forms\Components\Select::make('brands_id')
                     ->required()
                     ->searchable()
                     ->preload()
                     ->relationship('brands', 'name'),
                  
                 ]),

                Forms\Components\Section::make('Status')->schema([
                     Forms\Components\Toggle::make('in_stock')
                     ->required()
                     ->default(true),

                      Forms\Components\Toggle::make('is_active')
                     ->required()
                     ->default(true),

                      Forms\Components\Toggle::make('is_featured')
                     ->required(),

                      Forms\Components\Toggle::make('on_sale')
                     ->required(),
                     
                   ])
                ])->columnSpan(1),

                 

            ])->columns(3);
                }
    

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                
                Tables\Columns\TextColumn::make('name')
                        ->searchable(),

                 Tables\Columns\TextColumn::make('categories.name')
                        ->sortable(),

                 Tables\Columns\TextColumn::make('brands.name')
                        ->sortable(),
                
                 Tables\Columns\TextColumn::make('price')
                        ->money('GHS')
                        ->formatStateUsing(function ($state, $record) {
                            if ($record->on_sale && $record->sale_price) {
                                return '~~' . number_format($state, 2) . '~~';
                            }
                            return number_format($state, 2);
                        })
                        ->html()
                        ->sortable()
                        ->label('Original Price'),

                 Tables\Columns\TextColumn::make('sale_price')
                        ->money('GHS')
                        ->sortable()
                        ->label('Sale Price')
                        ->formatStateUsing(function ($state, $record) {
                            if ($state && $record->on_sale) {
                                return '<strong style="color: #e63946;">' . number_format($state, 2) . '</strong>';
                            }
                            return $state ? number_format($state, 2) : '-';
                        })
                        ->html(),

                 Tables\Columns\IconColumn::make('is_featured')
                       ->boolean(),

                  Tables\Columns\IconColumn::make('on_sale')
                       ->boolean(),

                  Tables\Columns\IconColumn::make('in_stock')
                       ->boolean(),

                  Tables\Columns\IconColumn::make('is_active')
                       ->boolean(),
                
                  Tables\Columns\TextColumn::make('created_at')
                       ->dateTime()
                       ->sortable()
                       ->toggleable(isToggledHiddenByDefault: true ),

                    Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true ),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('Categories')
                     ->relationship('Categories', 'name'),

                Tables\Filters\SelectFilter::make('Brands')
                     ->relationship('Brands', 'name'),
            ])
            ->actions([
               Tables\Actions\ActionGroup::make([
                 Tables\Actions\ViewAction::make(),
                 Tables\Actions\EditAction::make(),
                 Tables\Actions\DeleteAction::make(),
               ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                 Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

     public static function getNavigationBadge(): ?string{
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): string|array|null{
        return static::getModel()::count() > 10 ? 'success' : 'danger';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProducts::route('/create'),
            'edit' => Pages\EditProducts::route('/{record}/edit'),
        ];
    }
}
