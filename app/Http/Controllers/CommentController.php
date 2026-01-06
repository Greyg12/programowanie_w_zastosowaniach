<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\WorkHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment
     */
    public function store(Request $request, WorkHour $workHour)
    {
        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:1000', 'regex:/^[a-zA-Z0-9ąćęłńóśźżĄĆĘŁŃÓŚŹŻ\s\.,!?\-\/()]+$/u'],
        ]);

        Comment::create([
            'work_hour_id' => $workHour->id,
            'user_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Komentarz został dodany!');
    }

    /**
     * Remove the specified comment
     */
    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id() && !Auth::user()->canAccessAdmin()) {
            return back()->with('error', 'Nie masz uprawnień do usunięcia tego komentarza!');
        }

        $comment->delete();

        return back()->with('success', 'Komentarz został usunięty!');
    }
}
