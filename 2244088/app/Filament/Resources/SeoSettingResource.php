<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SeoSettingResource\Pages;
use App\Models\SeoSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SeoSettingResource extends Resource
{
    protected static ?string $model = SeoSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';
    
    protected static ?string $navigationGroup = 'Settings';
    
    protected static ?int $navigationSort = 4;
    
    protected static ?string $navigationLabel = 'SEO Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Page Identification')
                    ->schema([
                        Forms\Components\TextInput::make('page')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->helperText('Page identifier (e.g., home, about, contact)')
                            ->placeholder('home'),
                    ]),
                
                Forms\Components\Section::make('Basic Meta Tags')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')
                            ->required()
                            ->maxLength(60)
                            ->helperText('Recommended: 50-60 characters')
                            ->columnSpanFull(),
                        
                        Forms\Components\Textarea::make('meta_description')
                            ->rows(3)
                            ->maxLength(160)
                            ->helperText('Recommended: 150-160 characters')
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('meta_keywords')
                            ->maxLength(255)
                            ->helperText('Separate keywords with commas'),
                        
                        Forms\Components\TextInput::make('meta_author')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('canonical_url')
                            ->url()
                            ->maxLength(255)
                            ->helperText('Preferred URL for this page'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Open Graph (Social Media)')
                    ->schema([
                        Forms\Components\TextInput::make('og_title')
                            ->label('OG Title')
                            ->maxLength(255)
                            ->helperText('Title when shared on social media'),
                        
                        Forms\Components\Textarea::make('og_description')
                            ->label('OG Description')
                            ->rows(3)
                            ->maxLength(255)
                            ->helperText('Description when shared on social media'),
                        
                        Forms\Components\FileUpload::make('og_image')
                            ->label('OG Image')
                            ->image()
                            ->directory('seo')
                            ->maxSize(2048)
                            ->helperText('Image when shared on social media (Recommended: 1200x630px)')
                            ->columnSpanFull(),
                    ])
                    ->collapsed()
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                
                Tables\Columns\TextColumn::make('meta_title')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),
                
                Tables\Columns\TextColumn::make('meta_description')
                    ->limit(50)
                    ->toggleable(),
                
                Tables\Columns\ImageColumn::make('og_image')
                    ->label('OG Image')
                    ->square()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
            'index' => Pages\ListSeoSettings::route('/'),
            'create' => Pages\CreateSeoSetting::route('/create'),
            'edit' => Pages\EditSeoSetting::route('/{record}/edit'),
        ];
    }
}