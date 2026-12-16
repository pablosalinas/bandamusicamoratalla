<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Celebration;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class CelebrationController extends Controller
{
    public function index(Request $request)
    {
        $celebrations = Celebration::orderByDesc('id')->get();
        $editCelebration = null;

        if ($request->filled('edit')) {
            $editCelebration = Celebration::find($request->integer('edit'));
        }

        $daysBefore = (int) SiteSetting::getSetting('celebration_days_before', 5);
        $daysAfter = (int) SiteSetting::getSetting('celebration_days_after', 2);
        $cycleTime = max(1, (int) SiteSetting::getSetting('celebration_cycle_time', 5));
        $cycleLimit = max(0, (int) SiteSetting::getSetting('celebration_cycle_limit', 0));

        return view('admin.celebrations.index', compact(
            'celebrations',
            'editCelebration',
            'daysBefore',
            'daysAfter',
            'cycleTime',
            'cycleLimit'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['is_active'] = $request->boolean('is_active');

        Celebration::create($data);

        return redirect()
            ->route('admin.celebrations.index')
            ->with('success', 'Acontecimiento creado correctamente.');
    }

    public function edit(Celebration $celebration)
    {
        return redirect()->route('admin.celebrations.index', ['edit' => $celebration->id]);
    }

    public function update(Request $request, Celebration $celebration)
    {
        $data = $this->validatedData($request);

        $celebration->update($data);

        return redirect()
            ->route('admin.celebrations.index')
            ->with('success', 'Acontecimiento actualizado correctamente.');
    }

    public function toggle(Request $request, Celebration $celebration)
    {
        $isActive = $request->has('is_active')
            ? $request->boolean('is_active')
            : !$celebration->is_active;

        $celebration->update(['is_active' => $isActive]);

        return response()->json([
            'success' => true,
            'is_active' => $celebration->is_active,
        ]);
    }

    public function destroy(Celebration $celebration)
    {
        // SoftDeletes: marca deleted_at sin eliminar físicamente el registro
        $celebration->update(['is_active' => false]);
        $celebration->delete();

        return redirect()
            ->route('admin.celebrations.index')
            ->with('success', 'Acontecimiento desactivado y archivado correctamente.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'recurrence' => 'required|in:none,annual,monthly,easter',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'event_date' => 'nullable|date',
            'easter_offset' => 'nullable|integer',
            'days_before' => 'nullable|integer|min:0',
            'days_after' => 'nullable|integer|min:0',
            'display_duration' => 'nullable|integer|min:1',
            'effect_duration' => 'nullable|integer|min:1',
            'html_content' => 'nullable|string',
            'css_content' => 'nullable|string',
            'js_content' => 'nullable|string',
        ]);

        $recurrence = $validated['recurrence'];

        return [
            'name' => trim($validated['name']),
            'recurrence' => $recurrence,
            'start_date' => $recurrence === 'none' && !empty($validated['start_date']) ? $validated['start_date'] : null,
            'end_date' => $recurrence === 'none' && !empty($validated['end_date']) ? $validated['end_date'] : null,
            'event_date' => in_array($recurrence, ['annual', 'monthly'], true) && !empty($validated['event_date']) ? $validated['event_date'] : null,
            'easter_offset' => $recurrence === 'easter' ? (int) ($validated['easter_offset'] ?? 0) : null,
            'days_before' => $recurrence !== 'none' && $request->filled('days_before') ? max(0, (int) $validated['days_before']) : null,
            'days_after' => $recurrence !== 'none' && $request->filled('days_after') ? max(0, (int) $validated['days_after']) : null,
            'display_duration' => $request->filled('display_duration') ? max(1, (int) $validated['display_duration']) : null,
            'effect_duration' => $request->filled('effect_duration') ? max(1, (int) $validated['effect_duration']) : null,
            'html_content' => $validated['html_content'] ?? '',
            'css_content' => $validated['css_content'] ?? '',
            'js_content' => $validated['js_content'] ?? '',
        ];
    }
}
