<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Notice;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Fee;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        $events = Event::all();
        $notices = Notice::all();
        $latestnotices = Notice::latest()->take(3)->get();
        return view('welcome', compact('events', 'notices', 'latestnotices'));
    }

    public function categoryshow(string $slug)
    {
        $category = BlogCategory::where('slug', $slug)->firstOrFail();
        $categories = BlogCategory::where('id', '!=', $category->id)->get();

        $blogs = Blog::where('category_id', $category->id)->latest()->get();

        return view('category-show', compact('category', 'blogs', 'categories'));
    }

    public function noticeshow($id)
    {
        $latestnotices = Notice::latest()->take(5)->get();
        $notice = Notice::where('id', $id)->firstOrFail();
        return view('notice-show', compact('notice', 'latestnotices'));
    }

    public function blogshow($id)
    {
        $latestblogs = Blog::latest()->take(5)->get();
        $categories = BlogCategory::all();
        $blog = Blog::where('id', $id)->firstOrFail();
        return view('news-show', compact('blog', 'latestblogs', 'categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function academics()
    {
        return view('academics');
    }

    public function contact()
    {
        return view('contact');
    }

    public function admission()
    {
        return view('admission');
    }

    public function blog()
    {
        $latestblogs = Blog::latest()->take(5)->get();
        $blogs = Blog::with('category')->latest()->paginate(6);
        $categories = BlogCategory::all();
        return view('blogUpdates', compact('blogs', 'categories','latestblogs'));
    }

    public function login()
    {
        return view('student-login');
    }

    public function requestacc()
    {
        return view('request-acc');
    }

    public function dashboard()
    {
        $student = auth('student')->user();

        // 1. Notices
        $notices = Notice::latest('date')
            ->take(3)
            ->get()
            ->map(fn ($n) => [
                'title'    => $n->title,
                'category' => 'Notice',
                'date'     => $n->date
                    ? \Illuminate\Support\Carbon::parse($n->date)->format('j M Y')
                    : optional($n->created_at)->format('j M Y'),
            ])
            ->all();

        // 2. Homework
        $homework = \App\Models\Homework::where('grade', $student->grade)
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->get()
            ->map(function ($hw) use ($student) {
                $completion = \App\Models\HomeworkCompletion::where('homework_id', $hw->id)
                    ->where('student_id', $student->id)
                    ->first();

                return [
                    'id'      => $hw->id,
                    'title'   => $hw->title,
                    'subject' => $hw->subject,
                    'done'    => (bool) $completion,
                ];
            })
            ->all();

        $homeworkPending = collect($homework)->where('done', false)->count();

        // 3. Attendance (NEW)
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $attendanceRecords = \App\Models\Attendance::where('student_id', $student->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->get()
            ->keyBy(fn ($a) => $a->date->format('Y-m-d'));

        $attendanceDays = [];
        $firstOfMonth = now()->startOfMonth();
        $daysInMonth = now()->daysInMonth;

        // Leading blanks (grid starts on Sunday)
        for ($i = 0; $i < $firstOfMonth->dayOfWeek; $i++) {
            $attendanceDays[] = ['blank' => true];
        }

        $presentCount = 0;
        $absentCount = 0;

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = $firstOfMonth->copy()->day($d);
            $record = $attendanceRecords->get($date->format('Y-m-d'));
            $status = $record->status ?? ($date->isWeekend() ? 'holiday' : 'none');

            if ($status === 'present') $presentCount++;
            if ($status === 'absent') $absentCount++;

            $attendanceDays[] = [
                'day'    => $d,
                'status' => $status,
                'today'  => $date->isToday(),
            ];
        }

        // Calculate percentage (only based on days that were marked present or absent)
        $totalMarked = $presentCount + $absentCount;
        $attendancePercent = $totalMarked > 0 ? round(($presentCount / $totalMarked) * 100) : 0;

        // 4. Results
        $results = Result::where('student_id', $student->id)->latest()->get();
        $latestResult = $results->first();
        $latestAverage = null;
        $latestExamName = 'No exams yet';
        $subjectsList = $latestResult?->subjects ?? [];

        if ($latestResult) {
            $latestExamName = $latestResult->exam_name;
            $subjects = $latestResult->subjects ?? [];

            if (count($subjects) > 0) {
                $totalObtained = 0;
                $totalPossible = 0;

                foreach ($subjects as $subject) {
                    $totalObtained += $subject['obtained_marks'] ?? 0;
                    $totalPossible += $subject['total_marks'] ?? 0;
                }

                if ($totalPossible > 0) {
                    $latestAverage = round(($totalObtained / $totalPossible) * 100, 1);
                }
            }
        }

        $routine = [];

        // 5. Fees
        $unpaidFees = \App\Models\Fee::where('student_id', $student->id)
            ->where('is_paid', false)
            ->sum('amount');

        $feesDue = 'Rs. ' . number_format($unpaidFees);

        return view('student-dashboard', compact(
            'student',
            'notices',
            'homework',
            'results',
            'latestResult',
            'subjectsList',
            'routine',
            'attendanceDays',
            'homeworkPending',
            'attendancePercent',
            'latestAverage',
            'latestExamName',
            'feesDue',
        ));
    }

    public function profile()
    {
        $student = auth('student')->user();
        return view('student-profile', compact('student'));
    }

    public function changePassword()
    {
        $student = auth('student')->user();
        return view('student-change-password', compact('student'));
    }

    public function reportCard($id)
{
    $student = Auth::guard('student')->user();

    // Find the result and make sure it belongs to this student
    $result = Result::where('student_id', $student->id)->findOrFail($id);

    // Calculate totals for the report card
    $subjects = $result->subjects ?? [];
    $totalObtained = 0;
    $totalPossible = 0;

    foreach ($subjects as $sub) {
        $totalObtained += $sub['obtained_marks'] ?? 0;
        $totalPossible += $sub['total_marks'] ?? 0;
    }

    $percentage = $totalPossible > 0 ? round(($totalObtained / $totalPossible) * 100, 1) : 0;

    // Determine overall grade
    $overallGrade = match (true) {
        $percentage >= 90 => 'A+',
        $percentage >= 80 => 'A',
        $percentage >= 70 => 'B+',
        $percentage >= 60 => 'B',
        $percentage >= 50 => 'C+',
        $percentage >= 40 => 'C',
        default => 'F',
    };

    return view('student-report-card', compact(
        'student', 'result', 'subjects',
        'totalObtained', 'totalPossible', 'percentage', 'overallGrade'
    ));
}

    public function fees()
    {
        $student = Auth::guard('student')->user();

        $fees = Fee::where('student_id', $student->id)
            ->orderByDesc('due_date')
            ->orderByDesc('id')
            ->get();

        $totalBilled = $fees->sum('amount');
        $totalPaid = $fees->where('is_paid', true)->sum('amount');
        $totalDue = $totalBilled - $totalPaid;

        return view('student-fees', compact('fees', 'totalBilled', 'totalPaid', 'totalDue'));
    }

    public function invoice(Request $request, Fee $fee)
    {
        $student = Auth::guard('student')->user();

        abort_unless($fee->student_id == $student->id, 403);

        return view('student-invoice', compact('fee', 'student'));
    }
}
