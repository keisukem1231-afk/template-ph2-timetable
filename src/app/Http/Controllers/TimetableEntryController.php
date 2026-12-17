<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimetableEntry;
use Illuminate\Validation\Rule;
use App\Models\Course;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $timetableEntries = TimetableEntry::with('course')->get()
    ->sortBy([['course.day', 'asc'], ['course.period', 'asc']]);
        return view('entries.index', compact('timetableEntries'));
    }

    public function create()
    {
    $courses = Course::orderBy('day')->orderBy('period')
        ->get();   
    return view('entries.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            
        ], [
            'required' => '授業を一覧から選んでください',
            'course_id.exists' => '授業を一覧から選んでください',
        ] );

        $course = Course::find($request->input('course_id'));

        $taken = TimetableEntry::whereHas('course', function ($query) use ($course) {
            $query->where('day', $course->day)
                ->where('period', $course->period);
        })->exists();
        
        if ($taken) {
            return redirect()->back()->withErrors(['course_id' => 'この時間帯にはすでに授業が登録されています。'])->withInput();
        }
        
        TimetableEntry::create($validated);

        return redirect('/entries');


    }

    

    public function destroy($id)
    {
        $timetableEntry = TimetableEntry::findOrFail($id);
        $timetableEntry->delete();

        return redirect('/entries');
    }
}
