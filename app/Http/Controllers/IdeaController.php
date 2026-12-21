<?php

namespace App\Http\Controllers;

use App\IdeaStatus;
use App\Models\Idea;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class IdeaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $selectedStatus = IdeaStatus::tryFrom($status);

        /** @var User $user */
        $user = Auth::user();

        $ideas = $user
            ->ideas()
            ->when($selectedStatus, fn ($query) => $query->where('status', $selectedStatus->value))
            ->get();

        $statusCount = $user->ideas()->statusCounts();

        return view('idea.index', compact('ideas', 'status', 'statusCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Idea $idea)
    {
        Gate::authorize('view', $idea);


        return view('idea.show', compact('idea'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idea $idea)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Idea $idea)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idea $idea)
    {
        Gate::authorize('delete', $idea);
        $idea->delete();
        return redirect()->route('idea')->with('success', 'Idea deleted successfully.');
    }
}
