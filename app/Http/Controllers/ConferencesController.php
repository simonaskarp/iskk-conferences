<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConferenceRequest;
use App\Models\Conference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class ConferencesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $conference = new Conference();
        return view('conferences.index', ['conferences' => $conference->all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('conferences.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreConferenceRequest $request, Conference $conference)
    {
        $validated = $request->validated();
        $conferenceItem = $conference->create($validated);

        return redirect()
            ->route('conferences.show', ['conference' => $conferenceItem])
            ->with('success', __('app.layout.sweetalert.conference_created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('conferences.show', ['conference' => Conference::findOrFail($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('conferences.edit', ['conference' => Conference::findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreConferenceRequest $request, string $id)
    {
        $conference = (new Conference())->findOrFail($id);
        $validated = $request->validated();
        $conference->fill($validated);
        $conference->save();

        return redirect()
            ->route('conferences.show', ['conference' => $conference->id])
            ->with('success', __('app.layout.sweetalert.conference_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $conference = (new Conference())->findOrFail($id);
        $conference->delete();

        return redirect()
            ->route('conferences.index')
            ->with('success', __('app.layout.sweetalert.conference_deleted'));
    }
}
