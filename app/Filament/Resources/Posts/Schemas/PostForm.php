<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Select::make('status')
                ->label('Status')
                ->options(['draft' => 'Draf (belum tampil)', 'published' => 'Terbit (tampil di website)'])
                ->default('draft')
                ->required()
                ->native(false),

            DateTimePicker::make('published_at')
                ->label('Tanggal terbit')
                ->helperText('Kosongkan agar otomatis diisi saat status Terbit. Jangan isi tanggal di masa depan.'),

            TextInput::make('slug')
                ->label('Slug (alamat URL)')
                ->helperText('Kosongkan agar dibuat otomatis dari judul.')
                ->maxLength(255)
                ->unique(ignoreRecord: true)
                ->columnSpanFull(),

            FileUpload::make('cover')
                ->label('Gambar sampul')
                ->image()
                ->imageEditor()
                ->disk('public')
                ->directory('posts/covers')
                ->visibility('public')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(4096)
                ->helperText('JPG/PNG/WebP, maksimal 4 MB.')
                ->columnSpanFull(),

            Textarea::make('excerpt')
                ->label('Ringkasan')
                ->rows(2)
                ->maxLength(300)
                ->columnSpanFull(),

            MarkdownEditor::make('body')
                ->label('Isi berita')
                ->required()
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsDirectory('posts/attachments')
                ->helperText('Gambar di dalam isi berita: seret & lepas gambar ke editor.')
                ->columnSpanFull(),
        ]);
    }
}
