<?php
namespace App\Http\Controllers;


use App\Models\Section;
use App\Http\Requests\StoreSectionRequest;
use App\Http\Requests\UpdateSectionRequest;

class SectionController extends Controller
{
    // عرض جميع الشعب
    public function index()
    {
        $sections = Section::with(['course', 'instructor', 'semester'])->get();

        return view('sections.index', compact('sections'));
    }

    // فتح صفحة إنشاء شعبة جديدة
    public function create()
    {
        return view('sections.create');
    }

    //اضافة شعبة جديدة
    public function store(StoreSectionRequest $request)
{
    // استرجاع البيانات التي اجتازت التحقق
    $validated = $request->validated();

    // إضافة الشعبة
    Section::create($validated);

    return redirect()->route('sections.index')
        ->with('success', 'Section created successfully.');
}

    // عرض شعبة محددة مع تفاصيلها
    public function show($section)
    {
        $sectionData = Section::with([
            'course',
            'instructor',
            'semester',
            'students'
        ])->findOrFail($section);

        return view('sections.show', compact('sectionData'));
    }

    // تعديل شعبة
    public function edit($section)
    {
        $sectionData = Section::findOrFail($section);

        return view('sections.edit', compact('sectionData'));
    }

    // تعديل شعبة
    public function update(UpdateSectionRequest $request, $section)
{
    $sectionData = Section::findOrFail($section);

    // استرجاع البيانات التي اجتازت التحقق
    $validated = $request->validated();

    // تعديل بيانات الشعبة
    $sectionData->update($validated);

    return redirect()->route('sections.show', $sectionData->id)
        ->with('success', 'Section updated successfully.');
}

    // Delete a section
    public function destroy($section)
    {
        $sectionData = Section::findOrFail($section);

        if ($sectionData->students()->exists()) {
            return redirect()->route('sections.index')
                ->with('error', 'Cannot delete a section that has registered students.');
        }

        $sectionData->delete();

        return redirect()->route('sections.index')
            ->with('success', 'Section deleted successfully.');
    }
}

