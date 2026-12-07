<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-receipt-percent';
    protected static ?string $navigationGroup = 'Shop';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'number';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make('Items')->schema([
                    Forms\Components\Placeholder::make('items_list')->hiddenLabel()->content(fn (?Order $record) => $record ? new \Illuminate\Support\HtmlString(
                        '<table style="width:100%;font-size:.9rem;border-collapse:collapse">'.$record->items->map(fn ($i) => '<tr style="border-bottom:1px solid rgba(0,0,0,.06)"><td style="padding:.5rem 0">'.e($i->quantity).' × <b>'.e($i->name).'</b>'.($i->colour ? ' <span style="opacity:.6">('.e($i->colour).')</span>' : '').($i->sku ? '<br><small style="opacity:.6">'.e($i->sku).'</small>' : '').'</td><td style="text-align:right">'.rupiah($i->total).'</td></tr>')->implode('')
                        .'<tr><td style="padding:.5rem 0;opacity:.7">Subtotal</td><td style="text-align:right">'.rupiah($record->subtotal).'</td></tr>'
                        .'<tr><td style="opacity:.7">Delivery ('.e($record->shipping_zone).')</td><td style="text-align:right">'.($record->shipping ? rupiah($record->shipping) : 'Free').'</td></tr>'
                        .'<tr><td style="padding-top:.4rem"><b>Total</b></td><td style="text-align:right;padding-top:.4rem"><b>'.rupiah($record->total).'</b></td></tr></table>') : ''),
                ]),
                Forms\Components\Section::make('Customer')->columns(2)->schema([
                    Forms\Components\TextInput::make('customer_name')->required(),
                    Forms\Components\TextInput::make('customer_email')->email()->required(),
                    Forms\Components\TextInput::make('customer_phone')->required()->suffixAction(Forms\Components\Actions\Action::make('wa')->icon('heroicon-o-chat-bubble-left-ellipsis')->url(fn ($state) => 'https://wa.me/'.preg_replace('/\D/', '', (string) $state), true)),
                    Forms\Components\TextInput::make('country')->maxLength(2),
                    Forms\Components\TextInput::make('address')->columnSpanFull(),
                    Forms\Components\TextInput::make('city'), Forms\Components\TextInput::make('province'), Forms\Components\TextInput::make('postal_code'),
                    Forms\Components\Textarea::make('notes')->label('Customer notes')->disabled()->columnSpanFull(),
                ]),
            ]),
            Forms\Components\Group::make()->schema([
                Forms\Components\Section::make('Status')->schema([
                    Forms\Components\Select::make('status')->options(Order::STATUSES)->required()->native(false),
                    Forms\Components\Select::make('payment_status')->options(['unpaid' => 'Unpaid', 'paid' => 'Paid', 'refunded' => 'Refunded', 'failed' => 'Failed'])->required()->native(false),
                    Forms\Components\Placeholder::make('payment_method_view')->label('Payment method')->content(fn (?Order $record) => Order::PAYMENT[$record?->payment_method] ?? '—'),
                    Forms\Components\TextInput::make('courier')->placeholder('JNE, J&T, SiCepat, DHL…'),
                    Forms\Components\TextInput::make('tracking_number'),
                    Forms\Components\Textarea::make('admin_notes')->label('Internal notes')->rows(3),
                    Forms\Components\Placeholder::make('link')->label('Customer order page')->content(fn (?Order $record) => $record ? new \Illuminate\Support\HtmlString('<a href="'.e($record->url()).'" target="_blank" style="text-decoration:underline">Open</a>') : '—'),
                ]),
            ]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        $colors = ['pending' => 'warning', 'paid' => 'info', 'processing' => 'info', 'shipped' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'];
        return $table->defaultSort('created_at', 'desc')->columns([
            Tables\Columns\TextColumn::make('number')->searchable()->weight('bold')->copyable(),
            Tables\Columns\TextColumn::make('created_at')->label('Placed')->since()->sortable(),
            Tables\Columns\TextColumn::make('customer_name')->searchable()->description(fn ($record) => $record->city.' · '.$record->country),
            Tables\Columns\TextColumn::make('items_count')->counts('items')->label('Items'),
            Tables\Columns\TextColumn::make('total')->formatStateUsing(fn ($state) => rupiah($state))->sortable(),
            Tables\Columns\TextColumn::make('payment_status')->badge()->color(fn ($state) => $state === 'paid' ? 'success' : ($state === 'unpaid' ? 'warning' : 'danger')),
            Tables\Columns\TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => Order::STATUSES[$state] ?? $state)->color(fn ($state) => $colors[$state] ?? 'gray'),
            Tables\Columns\TextColumn::make('payment_method')->formatStateUsing(fn ($state) => Order::PAYMENT[$state] ?? $state)->toggleable(isToggledHiddenByDefault: true),
        ])->filters([
            Tables\Filters\SelectFilter::make('status')->options(Order::STATUSES),
            Tables\Filters\SelectFilter::make('payment_status')->options(['unpaid' => 'Unpaid', 'paid' => 'Paid', 'refunded' => 'Refunded', 'failed' => 'Failed']),
        ])->actions([
            Tables\Actions\Action::make('paid')->label('Mark paid')->icon('heroicon-o-banknotes')->color('success')->visible(fn ($record) => $record->payment_status !== 'paid')
                ->requiresConfirmation()->action(fn ($record) => $record->update(['payment_status' => 'paid', 'paid_at' => now(), 'status' => $record->status === 'pending' ? 'paid' : $record->status])),
            Tables\Actions\EditAction::make(),
        ])->bulkActions([
            Tables\Actions\BulkAction::make('csv')->label('Export CSV')->icon('heroicon-o-arrow-down-tray')->action(function ($records) {
                return response()->streamDownload(function () use ($records) {
                    $out = fopen('php://output', 'w');
                    fputcsv($out, ['Number', 'Placed', 'Status', 'Payment', 'Method', 'Customer', 'Email', 'Phone', 'Address', 'City', 'Country', 'Items', 'Subtotal', 'Delivery', 'Total']);
                    foreach ($records as $o) {
                        fputcsv($out, [$o->number, $o->created_at, $o->status, $o->payment_status, $o->payment_method, $o->customer_name, $o->customer_email, $o->customer_phone, $o->address, $o->city, $o->country, $o->items->map(fn ($i) => $i->quantity.'x '.$i->name)->implode('; '), $o->subtotal, $o->shipping, $o->total]);
                    }
                    fclose($out);
                }, 'viroliving-orders-'.now()->format('Ymd').'.csv');
            }),
        ]);
    }

    public static function getNavigationBadge(): ?string
    {
        $n = Order::whereIn('status', ['pending', 'paid'])->count();
        return $n ? (string) $n : null;
    }

    public static function canCreate(): bool { return false; }

    public static function getPages(): array
    {
        return ['index' => Pages\ListOrders::route('/'), 'edit' => Pages\EditOrder::route('/{record}/edit')];
    }
}
