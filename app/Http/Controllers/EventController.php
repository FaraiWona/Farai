<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    /**
     * Publicly accessible list of all events.
     */
    public function publicEvents()
    {
        $events = Event::where('start_time', '>=', now())
                        ->orderBy('start_time')
                        ->get();

        return response()->json($events);
    }

    /**
     * Display all events owned by the authenticated user.
     */
    public function index()
    {
        $events = auth()->user()->events;
        return response()->json($events);
    }

    /**
     * Store a newly created event for the authenticated user.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'required|date',
            'price' => 'required|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $event = auth()->user()->events()->create($validator->validated());

        return response()->json([
            'status' => true,
            'message' => 'Event created successfully',
            'event' => $event,
        ], 201);
    }

    /**
     * Show one event owned by the authenticated user.
     */
    public function show(string $id)
    {
        $event = auth()->user()->events()->find($id);
        if (!$event) {
            return response()->json([
                'status' => false,
                'message' => 'Event not found',
            ], 404);
        }

        return response()->json($event);
    }

    /**
     * Update a specific event belonging to the authenticated user.
     */
    public function update(Request $request, string $id)
    {
        $event = auth()->user()->events()->find($id);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'start_time' => 'sometimes|required|date',
            'price' => 'sometimes|required|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $event->update($validator->validated());

        return response()->json([
            'status' => true,
            'message' => 'Event updated successfully',
            'event' => $event,
        ]);
    }

    /**
     * Delete a specific event belonging to the authenticated user.
     */
    public function destroy(string $id)
    {
        $event = auth()->user()->events()->find($id);
        if (!$event) {
            return response()->json([
                'status' => false,
                'message' => 'Event not found',
            ], 404);
        }

        $event->delete();

        return response()->json([
            'status' => true,
            'message' => 'Event deleted successfully',
        ]);
    }
}
