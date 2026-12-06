<?php

namespace App\Filament\Resources\Accountreqs;

use App\Filament\Resources\Accountreqs\Pages\ListAccountreqs;
use App\Mail\StudentAccountApprovedMail;
use App\Models\Accountreq;
use App\Models\Student;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;
use UnitEnum;

class AccountreqResource extends Resource
{
    protected static ?string $model = Accountreq::class;

    protected static string|UnitEnum|null $navigationGroup = 'Students-Inquiries';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static ?string $recordTitleAttribute = 'FirstName';

    public static function canCreate(): bool { return false; }

    public static function canEdit(Model $record): bool { return false; }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('FirstName')->label('First Name')->searchable()->sortable(),
                TextColumn::make('LastName')->label('Last Name')->searchable()->sortable(),
                TextColumn::make('studentId')->label('Student Id')->searchable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('grade')->label('Grade Applied')->badge()->color('info')->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        default    => 'warning',
                    })
                    ->sortable(),
                TextColumn::make('created_at')->label('Submitted On')->dateTime()->sortable(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Approve Request')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve this request?')
                    ->modalDescription('A student account will be created and the login details will be emailed to the student.')
                    ->visible(fn (Accountreq $record): bool => $record->status === 'pending')
                    ->action(function (Accountreq $record): void {
                        // Duplicate guard
                        $exists = Student::where('email', $record->email)
                            ->orWhere('student_id', $record->studentId)
                            ->exists();

                        if ($exists) {
                            Notification::make()
                                ->title('Account already exists')
                                ->body('A student with this email or student ID already exists.')
                                ->danger()
                                ->send();
                            return;
                        }

                        // Permanent password: ewpes-{year}-{grade}
                        $plainPassword = 'ewpes-' . now()->year . '-' . $record->grade;

                        try {
                            DB::transaction(function () use ($record, $plainPassword) {
                                $student = Student::create([
                                    'first_name' => $record->FirstName,
                                    'last_name'  => $record->LastName,
                                    'student_id' => $record->studentId,
                                    'grade'      => $record->grade,
                                    'email'      => $record->email,
                                    'password'   => Hash::make($plainPassword),
                                ]);

                                $record->update([
                                    'status'      => 'approved',
                                    'approved_at' => now(),
                                ]);

                                Mail::to($student->email)
                                    ->send(new StudentAccountApprovedMail($student, $plainPassword));
                            });
                        } catch (Throwable $e) {
                            report($e);
                            Notification::make()
                                ->title('Approval failed')
                                ->body('The account was not created. Please check your mail settings and try again.')
                                ->danger()
                                ->send();
                            return;
                        }

                        Notification::make()
                            ->title('Request approved')
                            ->body("Login details were emailed to {$record->email}.")
                            ->success()
                            ->send();
                    }),

                ViewAction::make()->form([
                    TextInput::make('FirstName')->label('First Name'),
                    TextInput::make('LastName')->label('Last Name'),
                    TextInput::make('studentId')->label('Student Id'),
                    TextInput::make('email')->label('Email'),
                    TextInput::make('grade')->label('Grade Applied'),
                    TextInput::make('status')->label('Status'),
                ]),

                DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => ListAccountreqs::route('/'),
        ];
    }
}
