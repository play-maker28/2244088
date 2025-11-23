<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    
    protected static ?string $navigationGroup = 'Marketing';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Banner Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Forms\Components\Select::make('type')
                            ->required()
                            ->options([
                                'top' => 'Top Banner',
                                'sidebar' => 'Sidebar Banner',
                                'footer' => 'Footer Banner',
                                'popup' => 'Pop-up Banner',
                            ])
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state === 'popup') {
                                    $set('position', 'center');
                                }
                            }),
                        
                        Forms\Components\Select::make('position')
                            ->options(function (Forms\Get $get) {
                                $type = $get('type');
                                
                                return match($type) {
                                    'top' => ['top' => 'Top'],
                                    'sidebar' => [
                                        'left' => 'Left Sidebar',
                                        'right' => 'Right Sidebar'
                                    ],
                                    'footer' => ['bottom' => 'Bottom'],
                                    'popup' => ['center' => 'Center'],
                                    default => [
                                        'top' => 'Top',
                                        'left' => 'Left',
                                        'right' => 'Right',
                                        'bottom' => 'Bottom',
                                        'center' => 'Center',
                                    ]
                                };
                            })
                            ->required()
                            ->live(),
                        
                        Forms\Components\TextInput::make('order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Higher numbers appear first'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Banner Image & Link')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->required()
                            ->image()
                            ->directory('banners')
                            ->maxSize(2048)
                            ->imageEditor()
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('link')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://example.com')
                            ->helperText('Optional: URL when banner is clicked'),
                        
                        Forms\Components\Toggle::make('is_clickable')
                            ->label('Is Clickable')
                            ->default(true)
                            ->helperText('Enable/disable click action'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Display Schedule')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->columnSpanFull(),
                        
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Start Date')
                            ->displayFormat('d/m/Y')
                            ->helperText('Leave empty for no start date limit'),
                        
                        Forms\Components\DatePicker::make('end_date')
                            ->label('End Date')
                            ->displayFormat('d/m/Y')
                            ->helperText('Leave empty for no end date limit'),
                        
                        Forms\Components\TimePicker::make('start_time')
                            ->label('Start Time')
                            ->seconds(false)
                            ->helperText('Leave empty for all day'),
                        
                        Forms\Components\TimePicker::make('end_time')
                            ->label('End Time')
                            ->seconds(false)
                            ->helperText('Leave empty for all day'),
                        
                        Forms\Components\TextInput::make('display_duration')
                            ->label('Display Duration (seconds)')
                            ->numeric()
                            ->default(5)
                            ->minValue(1)
                            ->maxValue(60)
                            ->helperText('Only for pop-up banners')
                            ->visible(fn (Forms\Get $get) => $get('type') === 'popup'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->square(),
                
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'top' => 'info',
                        'sidebar' => 'warning',
                        'footer' => 'success',
                        'popup' => 'danger',
                    })
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('position')
                    ->badge(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                
                Tables\Columns\TextColumn::make('order')
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('start_date')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('end_date')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'top' => 'Top Banner',
                        'sidebar' => 'Sidebar Banner',
                        'footer' => 'Footer Banner',
                        'popup' => 'Pop-up Banner',
                    ]),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status'),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}