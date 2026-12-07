<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Turtle;
use Illuminate\Http\Request;

class CommentApiController extends Controller
{
    // GET /api/comments — список всех комментариев (с данными основной сущности turtle)
    public function index()
    {
        $comments = Comment::with(['user', 'turtle.user'])->latest('id')->get();

        return CommentResource::collection($comments);
    }

    // GET /api/comments/{comment} — один комментарий
    public function show(Comment $comment)
    {
        $comment->load(['user', 'turtle.user']);

        return new CommentResource($comment);
    }

    // POST /api/comments — добавление комментария (принимает turtle_id и body)
    public function store(Request $request)
    {
        $data = $request->validate([
            'turtle_id' => ['required', 'integer', 'exists:turtles,id'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $turtle = Turtle::findOrFail($data['turtle_id']);

        $comment = $turtle->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        $comment->load(['user', 'turtle.user']);

        return (new CommentResource($comment))
            ->response()
            ->setStatusCode(201);
    }

    // PUT /api/comments/{comment} — обновление комментария
    public function update(Request $request, Comment $comment)
    {
        if (! $request->user()->is_admin && $comment->user_id !== $request->user()->id) {
            abort(403, 'Нет прав на редактирование этого комментария.');
        }

        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $comment->update($data);
        $comment->load(['user', 'turtle.user']);

        return new CommentResource($comment);
    }
}