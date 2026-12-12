<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TimeSlotController extends Controller
{
    public function index(Request $request)
    {
        $sortDirection = $request->input('sortDirection', 'desc');

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $timeSlots = TimeSlot::orderBy('created_at', $sortDirection)
            ->orderBy('id', $sortDirection);

        if ($request->filled('date')) {
            $timeSlots->whereDate('start_at', $request->date);
        }

        if ($request->filled('status')) {
            $timeSlots->where('status', $request->status);
        }

        $timeSlots = $timeSlots->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)->withQueryString();

        return view('admin.time-slots.index', compact(
            'timeSlots',
            'sortDirection'
        ));
    }

    private function validateSlot(Request $request, $ignoreId = null)
    {
        $validated = $request->validate([
            'slot_date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,closed',
        ]);

        $startAt = $validated['slot_date'].' '.$validated['start_time'].':00';
        $endAt = $validated['slot_date'].' '.$validated['end_time'].':00';

        $query = TimeSlot::where('start_at', '<', $endAt)
            ->where('end_at', '>', $startAt);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'start_time' => 'This time slot overlaps with an existing time slot.',
            ]);
        }

        return [
            'start_at' => $startAt,
            'end_at' => $endAt,
            'capacity' => $validated['capacity'],
            'status' => $validated['status'],
        ];
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'date_from' => 'required|date_format:Y-m-d',
            'date_to' => 'required|date_format:Y-m-d|after_or_equal:date_from',
            'days' => 'required|array|min:1',
            'days.*' => 'required|integer|between:0,6|distinct',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i',
            'capacity' => 'required|integer|min:1',
        ]);

        $from = \Carbon\Carbon::parse($validated['date_from']);
        $to = \Carbon\Carbon::parse($validated['date_to']);

        if ($from->diffInDays($to) > 365) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'date_to' => 'The selected period cannot exceed one year.',
            ]);
        }

        $opening = \Carbon\Carbon::parse($validated['date_from'].' '.$validated['opening_time']);
        $closing = \Carbon\Carbon::parse($validated['date_from'].' '.$validated['closing_time']);

        $duration = $opening->diffInMinutes($closing);

        if ($closing->lte($opening) || $duration % 60 !== 0) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'closing_time' => 'Closing time must be after opening time, with a whole number of hours.',
            ]);
        }

        $created = 0;
        $skipped = 0;

        \Illuminate\Support\Facades\DB::transaction(function () use ($from, $to, $validated, &$created, &$skipped) {

            for ($date = $from->copy(); $date->lte($to); $date->addDay()) {

                if (!in_array($date->dayOfWeek, $validated['days'])) {
                    continue;
                }

                $slotStart = \Carbon\Carbon::parse(
                    $date->format('Y-m-d').' '.$validated['opening_time']
                );

                $dayClosing = \Carbon\Carbon::parse(
                    $date->format('Y-m-d').' '.$validated['closing_time']
                );

                while ($slotStart->copy()->addHour()->lte($dayClosing)) {

                    $slotEnd = $slotStart->copy()->addHour();

                    $overlap = \App\Models\TimeSlot::where('start_at', '<', $slotEnd)
                        ->where('end_at', '>', $slotStart)
                        ->exists();

                    if ($overlap) {
                        $skipped++;
                    } else {
                        \App\Models\TimeSlot::create([
                            'start_at' => $slotStart,
                            'end_at' => $slotEnd,
                            'capacity' => $validated['capacity'],
                            'status' => 'available',
                        ]);

                        $created++;
                    }

                    $slotStart = $slotEnd;
                }
            }
        });

        return redirect()
            ->route('admin.time-slots.index')
            ->with('success', "Generated {$created} time slots. Skipped {$skipped} existing or overlapping slots.");
    }

    public function store(Request $request)
    {
        TimeSlot::create($this->validateSlot($request));

        return redirect()
            ->route('admin.time-slots.index')
            ->with('success', 'Time slot added successfully.');
    }

    public function update(Request $request, $id)
    {
        $timeSlot = TimeSlot::findOrFail($id);

        if (substr($timeSlot->start_at, 0, 10) !== substr($timeSlot->end_at, 0, 10)) {
            return back()->with('error', 'This slot spans multiple dates and cannot be edited using this form.');
        }

        $timeSlot->update($this->validateSlot($request, $id));

        return redirect()
            ->route('admin.time-slots.index')
            ->with('success', 'Time slot updated successfully.');
    }

    public function destroy($id)
    {
        $timeSlot = TimeSlot::findOrFail($id);

        if ($timeSlot->bookings()->exists()) {
            return back()->with('error', 'Cannot delete a time slot with bookings.');
        }

        $timeSlot->delete();

        return redirect()
            ->route('admin.time-slots.index')
            ->with('success', 'Time slot deleted successfully.');
    }
}