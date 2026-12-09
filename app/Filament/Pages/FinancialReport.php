<?php

namespace App\Filament\Pages;

use App\Models\Donation;
use App\Models\CampaignDisbursement;
use App\Models\Category;
use App\Exports\FinancialExport;
use App\Filament\Widgets\FinancialReportStats;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section as ComponentsSection;
use Maatwebsite\Excel\Facades\Excel;

class FinancialReport extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';
    protected static ?string $navigationLabel = 'Laporan Keuangan';
    protected static ?string $title = 'Laporan Keuangan';

    protected string $view = 'filament.pages.financial-report';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'fromDate' => now()->startOfMonth()->toDateString(),
            'toDate' => now()->toDateString(),
            'categoryId' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ComponentsSection::make('Filter Laporan')
                    ->description('Tentukan periode dan kategori untuk menyaring data laporan.')
                    ->aside()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                DatePicker::make('fromDate')
                                    ->label('Dari Tanggal')
                                    ->live()
                                    ->native(false)
                                    ->displayFormat('d M Y'),
                                DatePicker::make('toDate')
                                    ->label('Sampai Tanggal')
                                    ->live()
                                    ->native(false)
                                    ->displayFormat('d M Y'),
                                Select::make('categoryId')
                                    ->label('Kategori')
                                    ->options(Category::pluck('name', 'id'))
                                    ->placeholder('Semua Kategori')
                                    ->live()
                                    ->searchable(),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('danger')
                ->action(fn () => $this->downloadPdf()),
            Action::make('downloadExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-document-text')
                ->color('success')
                ->action(fn () => $this->downloadExcel()),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            FinancialReportStats::make([
                'fromDate' => $this->data['fromDate'] ?? null,
                'toDate' => $this->data['toDate'] ?? null,
                'categoryId' => $this->data['categoryId'] ?? null,
            ]),
        ];
    }

    public function getSummaryData(): array
    {
        $fromDate = $this->data['fromDate'] ?? null;
        $toDate = $this->data['toDate'] ?? null;
        $categoryId = $this->data['categoryId'] ?? null;

        $donations = Donation::query()
            ->where('payment_status', 'paid')
            ->when($fromDate, fn ($query) => $query->whereDate('created_at', '>=', $fromDate))
            ->when($toDate, fn ($query) => $query->whereDate('created_at', '<=', $toDate))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->sum('amount');

        $disbursements = CampaignDisbursement::query()
            ->where('status', 'approved')
            ->when($fromDate, fn ($query) => $query->whereDate('disbursement_date', '>=', $fromDate))
            ->when($toDate, fn ($query) => $query->whereDate('disbursement_date', '<=', $toDate))
            ->sum('amount');

        return [
            'total_donations' => $donations,
            'total_disbursements' => $disbursements,
            'net_balance' => $donations - $disbursements,
            'donation_count' => Donation::where('payment_status', 'paid')
                ->when($fromDate, fn ($query) => $query->whereDate('created_at', '>=', $fromDate))
                ->when($toDate, fn ($query) => $query->whereDate('created_at', '<=', $toDate))
                ->count(),
        ];
    }

    public function downloadPdf()
    {
        $summary = $this->getSummaryData();
        $fromDate = $this->data['fromDate'];
        $toDate = $this->data['toDate'];
        $categoryId = $this->data['categoryId'];
        
        $donations = Donation::query()
            ->with('user')
            ->where('payment_status', 'paid')
            ->when($fromDate, fn ($query) => $query->whereDate('created_at', '>=', $fromDate))
            ->when($toDate, fn ($query) => $query->whereDate('created_at', '<=', $toDate))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('created_at', 'desc')
            ->get();

        $disbursements = CampaignDisbursement::query()
            ->where('status', 'approved')
            ->when($fromDate, fn ($query) => $query->whereDate('disbursement_date', '>=', $fromDate))
            ->when($toDate, fn ($query) => $query->whereDate('disbursement_date', '<=', $toDate))
            ->orderBy('disbursement_date', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.financial-pdf', [
            'summary' => $summary,
            'donations' => $donations,
            'disbursements' => $disbursements,
            'fromDate' => Carbon::parse($fromDate)->format('d/m/Y'),
            'toDate' => Carbon::parse($toDate)->format('d/m/Y'),
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, "Laporan-Keuangan-{$fromDate}-ke-{$toDate}.pdf");
    }

    public function downloadExcel()
    {
        $data = collect([]);
        $fromDate = $this->data['fromDate'];
        $toDate = $this->data['toDate'];
        $categoryId = $this->data['categoryId'];

        Donation::query()
            ->with(['user', 'category'])
            ->where('payment_status', 'paid')
            ->when($fromDate, fn ($query) => $query->whereDate('created_at', '>=', $fromDate))
            ->when($toDate, fn ($query) => $query->whereDate('created_at', '<=', $toDate))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->get()
            ->each(function($donation) use ($data) {
                $data->push([
                    'date' => $donation->created_at->format('d/m/Y'),
                    'description' => 'Donasi: ' . ($donation->is_anonymous ? 'Hamba Allah' : ($donation->user->name ?? 'User')),
                    'type' => 'Pemasukan',
                    'amount' => $donation->amount,
                ]);
            });

        CampaignDisbursement::query()
            ->where('status', 'approved')
            ->when($fromDate, fn ($query) => $query->whereDate('disbursement_date', '>=', $fromDate))
            ->when($toDate, fn ($query) => $query->whereDate('disbursement_date', '<=', $toDate))
            ->get()
            ->each(function($disbursement) use ($data) {
                $data->push([
                    'date' => Carbon::parse($disbursement->disbursement_date)->format('d/m/Y'),
                    'description' => 'Penyaluran: ' . $disbursement->recipient_name . ' (' . $disbursement->description . ')',
                    'type' => 'Pengeluaran',
                    'amount' => -$disbursement->amount,
                ]);
            });

        return Excel::download(new FinancialExport($data), "Laporan-Keuangan-{$fromDate}-ke-{$toDate}.xlsx");
    }
}
