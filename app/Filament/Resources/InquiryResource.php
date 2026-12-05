<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages;
use App\Models\Inquiry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;
    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';
    protected static ?string $navigationGroup = 'Leads';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationLabel = 'Enquiries';
    protected static ?string $modelLabel = 'Enquiry';
    protected static ?string $pluralModelLabel = 'Enquiries';

    public static function getNavigationBadge(): ?string
    {
        $n = Inquiry::where('status', 'new')->count();
        return $n ? (string) $n : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Contact')->schema([
                Forms\Components\Select::make('type')->options(Inquiry::types())->required(),
                Forms\Components\TextInput::make('name')->required(),
                Forms\Components\TextInput::make('email')->email()->required(),
                Forms\Components\TextInput::make('phone'),
                Forms\Components\TextInput::make('company'),
                Forms\Components\TextInput::make('role'),
                Forms\Components\TextInput::make('country'),
                Forms\Components\TextInput::make('brand_interest'),
                Forms\Components\TagsInput::make('products'),
                Forms\Components\TextInput::make('project_stage'),
                Forms\Components\Textarea::make('address')->columnSpanFull(),
                Forms\Components\Textarea::make('message')->rows(5)->columnSpanFull(),
            ])->columns(2)->columnSpan(2),
            Forms\Components\Section::make('Follow-up')->schema([
                Forms\Components\Select::make('status')->options(Inquiry::statuses())->required(),
                Forms\Components\Select::make('assigned_to')->relationship('assignee', 'name')->label('Assigned to'),
                Forms\Components\Textarea::make('notes')->rows(6)->helperText('Internal notes — never shown to the sender.'),
                Forms\Components\Placeholder::make('source')->content(fn (?Inquiry $record) => $record?->source_url),
                Forms\Components\Placeholder::make('utm')->label('Campaign')->content(fn (?Inquiry $record) => $record?->utm ? collect($record->utm)->map(fn ($v, $k) => "$k=$v")->implode(' · ') : '—'),
                Forms\Components\Placeholder::make('created_at')->label('Received')->content(fn (?Inquiry $record) => $record?->created_at?->format('j M Y, H:i').' ('.$record?->locale.')'),
            ])->columnSpan(1),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        $colors = ['new' => 'warning', 'in_progress' => 'info', 'won' => 'success', 'closed' => 'gray', 'spam' => 'danger'];
        return $table->defaultSort('created_at', 'desc')->poll('60s')->columns([
            Tables\Columns\TextColumn::make('created_at')->since()->sortable()->label('Received'),
            Tables\Columns\TextColumn::make('type')->badge()->formatStateUsing(fn ($state) => Inquiry::types()[$state] ?? $state),
            Tables\Columns\TextColumn::make('name')->searchable()->weight(fn ($record) => $record->read_at ? 'normal' : 'bold')->description(fn ($record) => $record->company),
            Tables\Columns\TextColumn::make('email')->searchable()->copyable(),
            Tables\Columns\TextColumn::make('country')->toggleable(),
            Tables\Columns\TextColumn::make('products')->badge()->limitList(2)->toggleable(),
            Tables\Columns\SelectColumn::make('status')->options(Inquiry::statuses()),
            Tables\Columns\TextColumn::make('assignee.name')->label('Owner')->toggleable(),
        ])->filters([
            Tables\Filters\SelectFilter::make('type')->options(Inquiry::types()),
            Tables\Filters\SelectFilter::make('status')->options(Inquiry::statuses()),
            Tables\Filters\Filter::make('created_at')->form([Forms\Components\DatePicker::make('from'), Forms\Components\DatePicker::make('until')])
                ->query(fn ($query, array $data) => $query->when($data['from'], fn ($q, $d) => $q->whereDate('created_at', '>=', $d))->when($data['until'], fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
        ])->actions([
            Tables\Actions\Action::make('reply')->icon('heroicon-o-envelope')->color('gray')->url(fn (Inquiry $record) => 'mailto:'.$record->email.'?subject='.rawurlencode('Re: your enquiry to Viro'), true),
            Tables\Actions\EditAction::make(),
        ])->bulkActions([Tables\Actions\BulkActionGroup::make([
            Tables\Actions\BulkAction::make('status')->label('Set status')->form([Forms\Components\Select::make('status')->options(Inquiry::statuses())->required()])->action(fn ($records, $data) => $records->each->update(['status' => $data['status']])),
            Tables\Actions\BulkAction::make('csv')->label('Download CSV')->icon('heroicon-o-arrow-down-tray')->action(function ($records) {
                return response()->streamDownload(function () use ($records) {
                    $out = fopen('php://output', 'w');
                    fputcsv($out, ['Received', 'Type', 'Status', 'Name', 'Email', 'Phone', 'Company', 'Role', 'Country', 'Brand', 'Products', 'Stage', 'Message', 'Source']);
                    foreach ($records as $r) {
                        fputcsv($out, [$record->created_at, $record->type, $record->status, $record->name, $record->email, $record->phone, $record->company, $record->role, $record->country, $record->brand_interest, implode('; ', (array) $record->products), $record->project_stage, $record->message, $record->source_url]);
                    }
                    fclose($out);
                }, 'viro-enquiries-'.now()->format('Ymd-His').'.csv');
            }),
            Tables\Actions\DeleteBulkAction::make(),
        ])]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListInquiries::route('/'), 'create' => Pages\CreateInquiry::route('/create'), 'edit' => Pages\EditInquiry::route('/{record}/edit')];
    }
}
