<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use filament\Forms\Set;
use filament\Forms\Get;
use Illuminate\Support\Str;
use App\Models\Products;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Number;
use App\Filament\Resources\OrderResource\RelationManagers\AddressRelationManager;



class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort  = 4;



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()->schema([
                    Forms\Components\Section::make('Order Information')->schema([
                        Forms\Components\Select::make('user_id')
                        ->label('Customer')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('payment_method')
                        ->options([
                            'stripe' => 'Stripe',
                            'cod' => 'Cash on Delivery'
                        ])
                            ->required(),

                    Forms\Components\Select::make('payment_status')
                        ->options([
                            'pending' => 'Pending',
                            'paid' => 'Paid',
                            'failed' => 'Failed'
                        ])
                        ->default('pending')
                        ->required(),

                    Forms\Components\ToggleButtons::make('status')
                         ->inline()
                         ->default('new')
                         ->required()
                         ->options([
                            'new' => 'New',
                            'processing' => '',
                            'shipped' => '',
                            'delivered' => '',
                            'cancelled' => '',
                         ])
                         ->colors([
                              'new' => 'info',
                            'processing' => 'warning',
                            'shipped' => 'success',
                            'delivered' => 'success',
                            'cancelled' => 'danger',
                         ])
                         ->icons([
                             'new' => 'heroicon-m-sparkles',
                            'processing' => 'heroicon-m-arrow-path',
                            'shipped' => 'heroicon-m-truck',
                            'delivered' => 'heroicon-m-check-badge',
                            'cancelled' => 'heroicon-m-x-circle',
                         ]),

                    Forms\Components\Select::make('currency')
                    ->options([
                        'ghs' => '₵',
                        'usd' => '$',
                        'eur' =>'€',
                        'gbp' => '£',
                        'cad' => '$'
                    ])
                    ->default('ghs')
                    ->required(),

                    Forms\Components\Select::make('shipping_method')
                       ->Options([
                        'fedex' => 'Fedex',
                        'dhl' => 'DHL',
                        'ups' => 'UPS',
                        'usps' => 'USPS'
                       ]),

                    Forms\Components\Textarea::make('notes')
                    ->columnSpanFull()
                    ])->columns(2),


                    Forms\Components\Section::make('Order Items')->schema([
                        Forms\Components\Repeater::make('items')
                        ->relationship()
                        ->schema([

                        Forms\Components\Select::make('product_id')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->distinct()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->columnSpan(4)
                            ->reactive()
                            ->afterStateUpdated(fn ($state , Set $set) => $set('unit_amount' , Products::find($state) ->price ?? 0))
                            ->afterStateUpdated(fn ($state , Set $set) => $set('total_amount' , Products::find($state) ->price ?? 0)),


                        Forms\Components\TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(1)
                            ->columnSpan(2)
                            ->reactive()
                            ->afterStateUpdated(fn ($state , Set $set , Get $get) => $set('total_amount' , $state * $get('unit_amount'))),
                            
                        
                        Forms\Components\TextInput::make('unit_amount')
                            ->numeric()
                            ->required()
                            ->disabled()
                            ->dehydrated()
                            ->columnSpan(3),
                        
                        Forms\Components\TextInput::make('total_amount')
                            ->numeric()
                            ->required()
                            ->dehydrated()
                            ->columnSpan(3 )
                           
                             ])->columns(12),

                        Forms\Components\Placeholder::make('grand_total_placeholder')  
                        ->label('Grand Total')  
                        ->content(function (Get $get, Set $set){
                            $total = 0;

                            if(!$repeaters = $get ('items')){
                                return $total; 
                            }
                            foreach($repeaters as $key => $repeater){
                                $total += $get("items.{$key}.total_amount");
                            }

                            $set('grand_total', $total);
                            return Number::currency($total,'GHS'); 
                        }),

                       Forms\Components\Hidden::make('grand_total')
                        ->default(0)
                     
                 ])

                ])->columnSpanFull()

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Customer')
                    ->sortable()
                    ->searchable(),   

                    Tables\Columns\TextColumn::make('grand_total')
                    ->money('GHS')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_status')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('currency')
                ->sortable()
                ->searchable(),

                Tables\Columns\TextColumn::make('shipping_method')
                ->sortable()
                ->searchable(),

                Tables\Columns\SelectColumn::make('status')
                     ->options([
                            'new' => 'New',
                            'processing' => 'Processing',
                            'shipped' => 'Shipping',
                            'delivered' => 'Delivery',
                            'cancelled' => 'Cancelled',
                         ])
                         ->searchable()
                         ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true)

                
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('Customer')
                ->relationship('user', 'name'),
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
            AddressRelationManager::class,
            RelationManagers\HistoriesRelationManager::class,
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
