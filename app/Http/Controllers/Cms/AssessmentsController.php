<?php

namespace App\Http\Controllers\Cms;

use App\DataTables\AssessmentAttemptsDataTable;
use App\DataTables\AssessmentDecksDataTable;
use App\DataTables\AssessmentSlidesDataTable;
use App\Exports\AssessmentDecksExport;
use App\Exports\AssessmentSlidesExport;
use App\Http\Controllers\Controller;
use App\Models\AssessmentDeck;
use App\Models\AssessmentSlide;
use App\Models\AssessmentSlideOption;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssessmentsController extends Controller
{
    // ------------------------------------------------------------------ DECKS

    public function decks(AssessmentDecksDataTable $dataTable)
    {
        return $dataTable->render('cms.assessments.decks');
    }

    public function createDeck()
    {
        return view('cms.assessments.deck-form');
    }

    public function storeDeck(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', 'unique:assessment_decks,slug'],
            'type' => ['required', 'in:learning_style,career_personality,big_five,custom'],
            'description' => ['nullable', 'string'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'is_quick_mode' => ['boolean'],
            'shuffle_slides' => ['boolean'],
            'show_progress_bar' => ['boolean'],
            'allow_back_navigation' => ['boolean'],
        ]);

        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_quick_mode'] = $request->boolean('is_quick_mode');
        $data['shuffle_slides'] = $request->boolean('shuffle_slides');
        $data['show_progress_bar'] = $request->boolean('show_progress_bar', true);
        $data['allow_back_navigation'] = $request->boolean('allow_back_navigation');

        AssessmentDeck::create($data);

        return redirect()->route('cms.assessments.decks.index')->with('success', 'Deck created.');
    }

    public function editDeck(AssessmentDeck $deck)
    {
        return view('cms.assessments.deck-form', compact('deck'));
    }

    public function updateDeck(Request $request, AssessmentDeck $deck)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:150', "unique:assessment_decks,slug,{$deck->id}"],
            'type' => ['required', 'in:learning_style,career_personality,big_five,custom'],
            'description' => ['nullable', 'string'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'is_quick_mode' => ['boolean'],
            'shuffle_slides' => ['boolean'],
            'show_progress_bar' => ['boolean'],
            'allow_back_navigation' => ['boolean'],
        ]);

        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_quick_mode'] = $request->boolean('is_quick_mode');
        $data['shuffle_slides'] = $request->boolean('shuffle_slides');
        $data['show_progress_bar'] = $request->boolean('show_progress_bar', true);
        $data['allow_back_navigation'] = $request->boolean('allow_back_navigation');

        $deck->update($data);

        return redirect()->route('cms.assessments.decks.index')->with('success', 'Deck updated.');
    }

    public function destroyDeck(AssessmentDeck $deck)
    {
        $deck->delete();
        return redirect()->route('cms.assessments.decks.index')->with('success', 'Deck deleted.');
    }

    public function toggleDeck(AssessmentDeck $deck)
    {
        $deck->update(['is_active' => !$deck->is_active]);
        return back()->with('success', 'Deck status toggled.');
    }

    // ------------------------------------------------------------------ SLIDES

    public function slides(AssessmentDeck $deck, AssessmentSlidesDataTable $dataTable)
    {
        $dataTable = new AssessmentSlidesDataTable($deck->id);
        return $dataTable->render('cms.assessments.slides', compact('deck'));
    }

    public function createSlide(AssessmentDeck $deck)
    {
        return view('cms.assessments.slide-form', compact('deck'));
    }

    public function storeSlide(Request $request, AssessmentDeck $deck)
    {
        $data = $request->validate([
            'card_type' => ['required', 'string'],
            'prompt' => ['required', 'string'],
            'dimension_mapping_json' => ['nullable', 'string'],
            'time_limit_seconds' => ['nullable', 'integer', 'min:0'],
            'auto_advance' => ['boolean'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['deck_id'] = $deck->id;
        $data['auto_advance'] = $request->boolean('auto_advance');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['dimension_mapping'] = $data['dimension_mapping_json']
            ? json_decode($data['dimension_mapping_json'], true)
            : null;
        unset($data['dimension_mapping_json']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('slides', 'public');
        } else {
            unset($data['image']);
        }

        $slide = AssessmentSlide::create($data);

        $deck->update(['total_slides' => $deck->slides()->count()]);

        return redirect()->route('cms.assessments.decks.slides.index', $deck)->with('success', 'Slide created.');
    }

    public function editSlide(AssessmentDeck $deck, AssessmentSlide $slide)
    {
        $slide->load('options');
        return view('cms.assessments.slide-form', compact('deck', 'slide'));
    }

    public function updateSlide(Request $request, AssessmentDeck $deck, AssessmentSlide $slide)
    {
        $data = $request->validate([
            'card_type' => ['required', 'string'],
            'prompt' => ['required', 'string'],
            'dimension_mapping_json' => ['nullable', 'string'],
            'time_limit_seconds' => ['nullable', 'integer', 'min:0'],
            'auto_advance' => ['boolean'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'max:2048'],
            'remove_image' => ['boolean'],
        ]);

        $data['auto_advance'] = $request->boolean('auto_advance');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['dimension_mapping'] = $data['dimension_mapping_json']
            ? json_decode($data['dimension_mapping_json'], true)
            : null;
        unset($data['dimension_mapping_json'], $data['remove_image']);

        if ($request->hasFile('image')) {
            if ($slide->image)
                \Storage::disk('public')->delete($slide->image);
            $data['image'] = $request->file('image')->store('slides', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($slide->image)
                \Storage::disk('public')->delete($slide->image);
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $slide->update($data);

        return redirect()->route('cms.assessments.decks.slides.index', $deck)->with('success', 'Slide updated.');
    }

    public function destroySlide(AssessmentDeck $deck, AssessmentSlide $slide)
    {
        $slide->delete();
        $deck->update(['total_slides' => $deck->slides()->count()]);
        return redirect()->route('cms.assessments.decks.slides.index', $deck)->with('success', 'Slide deleted.');
    }

    // ------------------------------------------------------------------ OPTIONS

    public function storeOption(Request $request, AssessmentDeck $deck, AssessmentSlide $slide)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'text' => ['nullable', 'string'],
            'dimension_weights_json' => ['nullable', 'string'],
            'order' => ['nullable', 'integer', 'min:0'],
            'option_image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['slide_id'] = $slide->id;
        $data['dimension_weights'] = $data['dimension_weights_json']
            ? json_decode($data['dimension_weights_json'], true)
            : null;
        unset($data['dimension_weights_json']);

        if ($request->hasFile('option_image')) {
            $data['image'] = $request->file('option_image')->store('slide-options', 'public');
        }
        unset($data['option_image']);

        AssessmentSlideOption::create($data);

        return back()->with('success', 'Option added.');
    }

    public function updateOption(Request $request, AssessmentDeck $deck, AssessmentSlide $slide, AssessmentSlideOption $option)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'text' => ['nullable', 'string'],
            'dimension_weights_json' => ['nullable', 'string'],
            'order' => ['nullable', 'integer', 'min:0'],
            'option_image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['dimension_weights'] = $data['dimension_weights_json']
            ? json_decode($data['dimension_weights_json'], true)
            : null;
        unset($data['dimension_weights_json']);

        if ($request->hasFile('option_image')) {
            if ($option->image)
                \Storage::disk('public')->delete($option->image);
            $data['image'] = $request->file('option_image')->store('slide-options', 'public');
        } elseif ($request->boolean('remove_option_image')) {
            if ($option->image)
                \Storage::disk('public')->delete($option->image);
            $data['image'] = null;
        }
        unset($data['option_image']);

        $option->update($data);

        return back()->with('success', 'Option updated.');
    }

    public function destroyOption(AssessmentDeck $deck, AssessmentSlide $slide, AssessmentSlideOption $option)
    {
        $option->delete();
        return back()->with('success', 'Option deleted.');
    }

    // ------------------------------------------------------------------ ATTEMPTS

    public function attempts(AssessmentAttemptsDataTable $dataTable)
    {
        return $dataTable->render('cms.assessments.attempts');
    }

    public function exportDecks(): BinaryFileResponse
    {
        $filename = 'assessment_decks_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new AssessmentDecksExport(), $filename);
    }

    public function exportSlides(Request $request): BinaryFileResponse
    {
        $filename = 'assessment_slides_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(
            new AssessmentSlidesExport($request->integer('deck_id') ?: null),
            $filename
        );
    }
}

