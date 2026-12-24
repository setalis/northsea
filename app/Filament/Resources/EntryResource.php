<?php

namespace App\Filament\Resources;

use App\Models\Category;
use App\Models\Entry;
use App\Models\Product;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

abstract class EntryResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        $kind = static::getModel()::KIND;
        $fields = [
            TextInput::make('title')->label($kind === 'product' ? 'Модель и наименование' : 'Название')->required()->maxLength(500)->live(onBlur: true)->afterStateUpdated(function ($state, Get $get, Set $set) {
                if (! $get('path') || str_ends_with($get('path'), '/')) {
                    $set('path', ($get('path') ?: static::PREFIX).Str::slug($state));
                }
            })->columnSpanFull(),
            Select::make('locale')->label('Язык')->options(['uk' => 'Українська', 'ru' => 'Русский'])->required()->default('uk')->live()->afterStateUpdated(function (Set $set) use ($kind) {
                if ($kind === 'product') {
                    $set('category_id', null);
                }
            }),
            DateTimePicker::make('published_at')->label('Опубликовать (UTC)')->placeholder('Черновик')->seconds(false)->native(false)->helperText('Оставьте пустым для черновика'),
        ];
        if ($kind === 'product') {
            $fields[] = Select::make('category_id')->label('Категория')->options(fn (Get $get) => Category::whereLocale($get('locale'))->pluck('title', 'id'))->searchable()->required()->live()->afterStateUpdated(function ($state, Set $set, Get $get) {
                if ($category = Category::find($state)) {
                    $set('path', $category->path.'/'.basename($get('path') ?: Str::slug($get('title') ?? '')));
                }
            });
            $fields[] = TextInput::make('grade')->label('Вязкость SAE')->placeholder('5W-30')->maxLength(32);
        }
        $fields[] = TextInput::make('path')->label('Адрес страницы')->readOnly(fn (?Entry $record) => $record instanceof Category && $record->products()->exists())->prefix('/')->required()->maxLength(240)->regex('~^(?!(?:admin|ru|search|livewire)(?:/|$))[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*$~')->rules([fn (Get $get, ?Entry $record) => function ($attribute, $value, $fail) use ($get, $record, $kind) {
            if (Entry::whereLocale($get('locale'))->wherePath($value)->get()->contains(fn ($r) => $r->type !== $kind || $r->id !== $record?->id)) {
                $fail('Адрес уже занят');
            }
            if ($kind === 'product' && dirname($value) !== Category::find($get('category_id'))?->path) {
                $fail('Адрес должен начинаться с пути категории');
            }
        }])->columnSpanFull();
        if (in_array($kind, ['product', 'category'])) {
            $fields[] = TextInput::make('position')->label('Порядок в каталоге')->numeric()->required()->default(100);
        }
        $sections = [Section::make(static::getPluralModelLabel())->columns(2)->schema($fields)];
        $editor = fn ($key, $label) => RichEditor::make($key)->label($label)->fileAttachmentsDisk('public')->fileAttachmentsVisibility('public')->columnSpanFull();
        if ($kind === 'page') {
            $sections[] = static::builder();
        } else {
            $sections[] = Section::make($kind === 'product' ? 'Описание товара' : 'Содержание')->schema([
                Textarea::make('description')->label(in_array($kind, ['article', 'news', 'sport']) ? 'Анонс' : 'Краткое описание')->rows(3),
                $editor('body', $kind === 'category' ? 'Введение в категорию' : 'Основной текст'),
            ]);
        }
        if ($kind === 'product') {
            $sections[] = Section::make('Параметры и документы')->schema([
                TextInput::make('buy')->label('Ссылка на покупку')->url()->maxLength(255),
                TextInput::make('tds')->label('Ссылка на технический паспорт')->regex('~^(?:/assets/|https://)~')->maxLength(255),
                $editor('technical', 'Характеристики, фасовка и допуски'),
            ]);
        }
        $sections[] = Section::make('Оформление')->collapsible()->schema([
            FileUpload::make('upload')->label($kind === 'product' ? 'Фотография товара' : 'Обложка')->image()->disk('public')->visibility('public')->directory('covers')->maxSize(5120),
            ...($kind === 'page' ? [Textarea::make('description')->label('Описание для поисковых систем')] : []),
        ]);

        return $schema->columns(1)->components($sections);
    }

    protected static function builder(): Builder
    {
        $heading = fn () => TextInput::make('heading')->label('Заголовок');
        $photo = fn ($key = 'photo') => FileUpload::make($key)->label('Изображение')->image()->disk('public')->visibility('public')->directory('covers')->maxSize(5120);
        $hide = fn () => Section::make('Анимация и видимость')->collapsed()->columns(2)->schema([
            Select::make('motion')->label('Появление')->options(['rise' => 'Подъём', 'fade' => 'Проявление', 'zoom' => 'Приближение', 'none' => 'Без анимации'])->default('rise'),
            TextInput::make('duration')->label('Длительность, мс')->integer()->minValue(150)->maxValue(1800)->default(650),
            TextInput::make('delay')->label('Задержка, мс')->integer()->minValue(0)->maxValue(1200)->default(0),
            Toggle::make('hidden')->label('Скрыть блок'),
        ]);
        $text = fn () => Textarea::make('text')->label('Текст')->rows(4);

        return Builder::make('blocks')->label('Конструктор страницы')->columnSpanFull()->collapsible()->cloneable()->blocks([
            Block::make('hero')->label('Главный баннер')->schema([$heading()->required(), $text(), $photo(),
                Repeater::make('slides')->label('Дополнительные слайды')->defaultItems(0)->schema([$heading()->required(), $text(), $photo(), Select::make('scene')->label('Фото из архива')->options(['oils' => 'Оливи', 'plant' => 'Завод', 'race' => 'Гонки'])->default('oils'), TextInput::make('label')->label('Надпись кнопки')->required(), TextInput::make('target')->label('Путь страницы')->required()->regex('~^[a-zA-Z0-9/_-]+$~')]),
                Toggle::make('autoplay')->label('Автопоказ каждые 9 секунд'), $hide()]),
            Block::make('text')->label('Текст с изображением')->schema([$heading(), $text(), $photo(), $hide()]),
            Block::make('gallery')->label('Галерея')->schema([$heading(), $photo('photos')->multiple()->reorderable()->required(), $hide()]),
            Block::make('faq')->label('Вопросы и ответы')->schema([$heading(), Repeater::make('questions')->label('Вопросы')->schema([TextInput::make('question')->label('Вопрос')->required(), Textarea::make('answer')->label('Ответ')->required()]), $hide()]),
            Block::make('download')->label('Документ PDF')->schema([$heading()->required(), FileUpload::make('pdf')->label('PDF')->disk('public')->directory('documents')->visibility('public')->acceptedFileTypes(['application/pdf'])->maxSize(20480)->required(), $hide()]),
            Block::make('rich')->label('Форматированный текст')->schema([RichEditor::make('body')->label('Содержание')->fileAttachmentsDisk('public')->fileAttachmentsVisibility('public'), $hide()]),
            Block::make('html')->label('HTML и таблицы')->schema([Textarea::make('body')->rows(12)->label('Разметка'), $hide()]),
            Block::make('feed')->label('Подборка')->schema([$heading(), Select::make('kind')->label('Раздел')->options(array_diff_key(Entry::TYPES, ['page' => 1]))->required(), TextInput::make('limit')->numeric()->integer()->minValue(1)->maxValue(200)->default(4)->required()->label('Количество'), $hide()]),
            Block::make('cta')->label('Кнопка')->schema([$heading(), TextInput::make('url')->url()->required(), TextInput::make('label')->label('Подпись')->required(), $hide()]),
            Block::make('factory')->label('О производстве')->schema([$heading()->required(), $text(), $photo(), $hide()]),
            Block::make('numbers')->label('Статистика каталога')->schema([$hide()]),
            Block::make('brands')->label('Бегущая строка линеек')->schema([TextInput::make('lines')->label('Линейки через запятую')->required()->default('Wave Power, Tidal Power, Gear Power, Sport Power'), $hide()]),
            Block::make('approvals')->label('Подбор и сертификаты')->schema([$heading()->required(), $text(), $hide()]),
            Block::make('racing')->label('Баннер автоспорта')->schema([$heading()->required(), $text(), $photo(), $hide()]),
            Block::make('advisor')->label('Подбор масла')->schema([$hide()]),
        ])->addActionLabel('Добавить блок');
    }

    public static function table(Table $table): Table
    {
        $kind = static::getModel()::KIND;
        $cols = [];
        if ($kind !== 'page') {
            $cols[] = ImageColumn::make('cover')->label('')->state(fn (Entry $record) => $record->cover() ? url($record->cover()) : null)->imageSize(54);
        }
        $cols[] = TextColumn::make('title')->label($kind === 'product' ? 'Товар' : 'Название')->description(fn (Entry $record) => $kind === 'page' ? $record->link() : null)->wrap()->searchable()->sortable();
        $filters = [SelectFilter::make('locale')->label('Язык')->options(['uk' => 'UA', 'ru' => 'RU'])];
        if ($kind === 'product') {
            $cols[] = TextColumn::make('category.title')->label('Категория')->wrap();
            $cols[] = TextColumn::make('grade')->label('SAE')->badge()->sortable();
            $filters[] = SelectFilter::make('category_id')->label('Категория')->relationship('category', 'title')->searchable()->preload();
            $filters[] = SelectFilter::make('grade')->label('SAE')->options(fn () => Product::whereNotNull('grade')->distinct()->pluck('grade', 'grade'));
        }
        if ($kind === 'category') {
            $cols[] = TextColumn::make('products_count')->counts('products')->label('Товаров')->sortable();
        }
        if (in_array($kind, ['product', 'category'])) {
            $cols[] = TextColumn::make('position')->label('Порядок')->sortable();
        }
        if ($kind === 'page') {
            $cols[] = TextColumn::make('updated_at')->label('Изменено')->since()->sortable();
        }
        $cols[] = TextColumn::make('locale')->label('Язык')->badge();
        $cols[] = TextColumn::make('published_at')->label('Публикация')->dateTime('d.m.Y H:i')->placeholder('Черновик')->sortable()->color(fn ($state) => $state && Carbon::parse($state)->isFuture() ? 'warning' : 'success');

        return $table->columns($cols)->defaultSort('updated_at', 'desc')->filters($filters)->recordActions([
            EditAction::make(), Action::make('open')->label('Просмотр')->url(fn (Entry $record) => $record->link().'?preview=1')->openUrlInNewTab(),
            DeleteAction::make()->hidden(fn (Entry $record) => $kind === 'category' && $record->products()->exists()),
        ]);
    }
}
