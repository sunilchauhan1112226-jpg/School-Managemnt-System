<?php

namespace App\Filament\Resources\Fees\Pages;

use App\Filament\Resources\Fees\FeeResource;
use Filament\Resources\Pages\Page;
use App\Models\Student;
use App\Models\Fee;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;

class BulkFeeGenerator extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = FeeResource::class;
    protected string $view = 'filament.resources.fees.pages.bulk-fee-generator';
    protected static ?string $navigationLabel = 'Class Fee Register';
    protected static ?string $title = 'Class Fee Register';

    public ?array $data = [];

    public $students = [];
    public $fees = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('grade')
                    ->label('Select Class / Grade')
                    ->options(fn () => Student::query()->distinct()->orderBy('grade')->pluck('grade', 'grade')->toArray())
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn () => $this->loadStudents()),
            ])
            ->statePath('data');
    }

    public function loadStudents()
    {
        $grade = $this->data['grade'] ?? null;

        if (!$grade) {
            $this->students = [];
            return;
        }

        $this->students = Student::where('grade', $grade)->orderBy('first_name')->get()->toArray();

        $this->fees = [];
        foreach ($this->students as $s) {
            $this->fees[$s['id']] = [
                'title' => 'Tuition Fee',
                'amount' => '',
                'due_date' => now()->addDays(7)->format('Y-m-d'),
            ];
        }
    }

    public function saveFees()
    {
        $count = 0;
        foreach ($this->fees as $studentId => $feeData) {
            // Safely check if amount exists and is greater than 0
            $amount = $feeData['amount'] ?? null;

            if (!empty($amount) && $amount > 0) {
                Fee::create([
                    'student_id' => $studentId,
                    'title' => $feeData['title'] ?? 'General Fee',
                    'amount' => $amount,
                    'due_date' => $feeData['due_date'] ?? now()->addDays(7)->format('Y-m-d'),
                    'is_paid' => false,
                ]);
                $count++;
            }
        }

        Notification::make()
            ->title("Successfully saved {$count} bills!")
            ->success()
            ->send();

        $this->form->fill();
        $this->students = [];
        $this->fees = [];
    }

    public static function canAccess(array $parameters = []): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('history')
                ->label('View Fee History')
                ->icon('heroicon-o-clock')
                ->color('gray')
                ->url(FeeResource::getUrl('index')),
        ];
    }
}
