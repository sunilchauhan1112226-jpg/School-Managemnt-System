<?php

namespace App\Filament\Resources\Attendances\Pages;

use App\Filament\Resources\Attendances\AttendanceResource;
use Filament\Resources\Pages\Page;
use App\Models\Student;
use App\Models\Attendance;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;

class AttendanceRegister extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = AttendanceResource::class;

    protected string $view = 'filament.resources.attendances.pages.attendance-register';

    protected static ?string $navigationLabel = 'Attendance Register';

    protected static ?string $title = 'Daily Attendance Register';

    public ?array $data = [];

    public $students = [];
    public $attendanceStatus = [];

    public function mount(): void
    {
        $this->form->fill([
            'date' => now()->format('Y-m-d'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('grade')
                    ->label('Select Class / Grade')
                    ->options(fn () => Student::query()
                        ->distinct()
                        ->orderBy('grade')
                        ->pluck('grade', 'grade')
                        ->toArray())
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn () => $this->loadStudents()),

                DatePicker::make('date')
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn () => $this->loadStudents()),
            ])
            ->statePath('data');
    }

    public function loadStudents()
    {
        $grade = $this->data['grade'] ?? null;
        $date = $this->data['date'] ?? null;

        if (!$grade || !$date) {
            $this->students = [];
            return;
        }

        // Get students, but avoid Livewire Eloquent serialization issues
        $this->students = Student::where('grade', $grade)->orderBy('first_name')->get()->toArray();

        $existing = Attendance::where('date', $date)
            ->whereIn('student_id', collect($this->students)->pluck('id')->toArray())
            ->get()
            ->keyBy('student_id');

        $this->attendanceStatus = [];
        foreach ($this->students as $student) {
            $this->attendanceStatus[$student['id']] = $existing->has($student['id'])
                ? $existing[$student['id']]->status
                : 'present'; // Default to present
        }
    }

    public function markAllHoliday()
    {
        foreach ($this->students as $student) {
            $this->attendanceStatus[$student['id']] = 'holiday';
        }
    }

    public function saveAttendance()
    {
        $date = $this->data['date'];

        if (!$date || empty($this->attendanceStatus)) {
            return;
        }

        foreach ($this->attendanceStatus as $studentId => $status) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $date],
                ['status' => $status]
            );
        }

        Notification::make()
            ->title('Attendance Saved Successfully')
            ->success()
            ->send();
    }

    public static function canAccess(array $parameters = []): bool
    {
        return true;
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('history')
                ->label('View History')
                ->icon('heroicon-o-clock')
                ->color('gray')
                ->url(AttendanceResource::getUrl('index')),
        ];
    }
}
