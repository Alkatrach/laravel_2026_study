<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TurtleResource;
use App\Models\Turtle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

class TurtleApiController extends Controller
{
    // GET /api/turtles список записей
    public function index()
    {
        $turtles = Turtle::with('user')->latest('id')->get();

        return TurtleResource::collection($turtles);
    }

    // GET /api/turtles/{turtle} одна запись
    public function show(Turtle $turtle)
    {
        $turtle->load('user');

        return new TurtleResource($turtle);
    }

    // POST /api/turtles добавление записи
    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $turtle = $request->user()->turtles()->create($data);
        $turtle->load('user');

        return (new TurtleResource($turtle))
            ->response()
            ->setStatusCode(201);
    }

    // PUT /api/turtles/{turtle} обновление записи
    public function update(Request $request, Turtle $turtle)
    {
        Gate::forUser($request->user())->authorize('update-turtle', $turtle); //явная авторизация

        $data = $this->validated($request, isUpdate: true);

        if ($request->hasFile('image')) {
            if ($turtle->image) {
                Storage::disk('public')->delete($turtle->image);
            }
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $turtle->update($data);
        $turtle->load('user');

        return new TurtleResource($turtle);
    }

    private function validated(Request $request, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        $data = $request->validate([
            'title' => [$required, 'string', 'max:255'],
            'type' => [$required, 'string', 'max:255'],
            'description' => [$required, 'string'],
            'details' => ['nullable', 'string'],
            'publication_date' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        unset($data['image']);

        return $data;
    }

    private function saveImage($file): string
    {
        $image = ImageManager::usingDriver(Driver::class)
            ->decodePath($file->getRealPath())
            ->cover(800, 500);

        $path = 'turtles/' . Str::uuid() . '.jpg';

        Storage::disk('public')->put($path, (string) $image->encodeUsingFormat(Format::JPEG, quality: 85));

        return $path;
    }
}