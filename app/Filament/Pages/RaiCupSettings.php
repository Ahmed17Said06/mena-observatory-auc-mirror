<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\SavesStaticContent;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class RaiCupSettings extends Page implements HasForms
{
    use InteractsWithForms, SavesStaticContent;

    protected static ?string $navigationIcon  = 'heroicon-o-star';
    protected static ?string $navigationLabel = 'RAI Cup Page';
    protected static ?string $navigationGroup = 'Page Content';
    protected static ?int    $navigationSort  = 7;
    protected static string  $view            = 'filament.pages.announcement-bar-settings';

    // Applications box on the RAI Cup page (/rai-cup)
    public bool   $apply_open        = false;
    public string $apply_url         = '';
    public string $apply_deadline_en = '';
    public string $apply_deadline_ar = '';

    // First-edition awards ceremony announcement (/news/rai-cup-2026)
    public string $hero_title    = '';
    public string $hero_subtitle = '';
    public string $event_date    = '';
    public string $event_location = '';
    public string $body          = '';

    public function mount(): void
    {
        $this->apply_open        = in_array(strtolower(trim($this->getVal('rai_cup_apply_open', 'no'))), ['yes', 'true', '1', 'on'], true);
        $this->apply_url         = $this->getVal('rai_cup_apply_url');
        $this->apply_deadline_en = $this->getVal('rai_cup_apply_deadline');
        $this->apply_deadline_ar = $this->getArVal('rai_cup_apply_deadline');

        $this->hero_title     = $this->getVal('rai_cup_hero_title');
        $this->hero_subtitle  = $this->getVal('rai_cup_hero_subtitle');
        $this->event_date     = $this->getVal('rai_cup_event_date');
        $this->event_location = $this->getVal('rai_cup_event_location');
        $this->body           = $this->getRichVal('rai_cup_body');
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make('Applications')
                ->description('The box at the top of the RAI Cup page (/rai-cup). While applications are closed it reads "Applications for the next edition of the RAI Cup are not open yet."')
                ->schema([
                    Toggle::make('apply_open')
                        ->label('Applications are open')
                        ->helperText('Turn on to show an "Apply now" button linking to the application form.')
                        ->onColor('success')
                        ->reactive(),
                    TextInput::make('apply_url')
                        ->label('Application form URL')
                        ->placeholder('https://...')
                        ->url()
                        ->required(fn (callable $get) => (bool) $get('apply_open'))
                        ->columnSpanFull(),
                    TextInput::make('apply_deadline_en')
                        ->label('Deadline (EN)')
                        ->placeholder('e.g. 10 September 2027')
                        ->columnSpan(1),
                    TextInput::make('apply_deadline_ar')
                        ->label('Deadline (AR)')
                        ->placeholder('مثال: 10 سبتمبر 2027')
                        ->columnSpan(1),
                ])
                ->columns(2),

            Section::make('First-edition awards ceremony announcement')
                ->description('The news page at /news/rai-cup-2026.')
                ->schema([
                    TextInput::make('hero_title')->label('Hero Title')->columnSpanFull(),
                    TextInput::make('hero_subtitle')->label('Hero Subtitle')->columnSpanFull(),
                    TextInput::make('event_date')->label('Event Date')->columnSpanFull(),
                    TextInput::make('event_location')->label('Event Location')->columnSpanFull(),
                    RichEditor::make('body')->label('Page Body')->columnSpanFull(),
                ])
                ->collapsible(),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->saveKey('rai_cup_apply_open', $data['apply_open'] ? 'yes' : 'no');
        $this->saveKey('rai_cup_apply_url',  $data['apply_url'] ?? '');
        $this->saveKeyBilingual('rai_cup_apply_deadline', $data['apply_deadline_en'] ?? '', $data['apply_deadline_ar'] ?? '');

        $this->saveOrClear('rai_cup_hero_title',     $data['hero_title']);
        $this->saveOrClear('rai_cup_hero_subtitle',  $data['hero_subtitle']);
        $this->saveOrClear('rai_cup_event_date',     $data['event_date']);
        $this->saveOrClear('rai_cup_event_location', $data['event_location']);
        $this->saveOrClear('rai_cup_body',           $data['body']);
        Notification::make()->title('RAI Cup page updated')->success()->send();
    }

    /**
     * The ceremony page shows its built-in English and Arabic text for any key
     * that has no row. An empty field removes the row instead of saving a
     * blank one, so saving this form for the applications box never empties
     * that page.
     */
    private function saveOrClear(string $key, ?string $value): void
    {
        if (trim(strip_tags((string) $value)) === '') {
            \App\Models\static_content::where('key', $key)->delete();
            return;
        }
        $this->saveKey($key, $value);
    }
}
