<?php
declare(strict_types=1);
namespace App\Http\Controllers\Api\V1;

use App\Enums\DocumentStatus;
use App\Enums\DocumentType;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\DocumentResource;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\Rule;
use App\Models\UserDocument;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Format;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class DocumentsController extends Controller
{
    private const DOCUMENT_DIRECTORY = 'documents';
    private const THUMBNAIL_DIRECTORY = 'thumbnails';
    private const THUMBNAIL_WIDTH = 128;
    private const THUMBNAIL_HEIGHT = 128;

    public function store(Request $request): Response
{
    $validated = $request->validate([
        'type' => ['required', Rule::enum(DocumentType::class)],
        'document' => [
            'required',
            'file',
            'mimes:jpg,jpeg,png',
            'max:5120',
        ],
    ]);

    $file = $request->file('document');

    if (!$file) {
        return response()->json([
            'message' => 'Nie przesłano pliku.',
        ], 422);
    }

    $path = $file->store(self::DOCUMENT_DIRECTORY);

    $user = $request->user();

    UserDocument::create([
        'user_id' => $user->id,
        'document_type' => $validated['type'],
        'file_path' => $path,
        'file_name' => basename($path),
        'document_status' => DocumentStatus::PENDING,
    ]);

    // Miniatury generujemy wyłącznie dla JPG i PNG.
    if (in_array($file->getMimeType(), ['image/jpeg', 'image/png'], true)) {
        $thumbDir = storage_path('app/private/' . self::THUMBNAIL_DIRECTORY . '/');

        File::ensureDirectoryExists($thumbDir);

        $manager = new ImageManager(Driver::class);

        $image = $manager->decodePath(Storage::path($path));
        $image->scaleDown(self::THUMBNAIL_WIDTH, self::THUMBNAIL_HEIGHT);

        $encoded = $image->encodeUsingFormat(Format::WEBP);

        $thumbName = basename($path) . '.webp';

        $encoded->save($thumbDir . $thumbName);
    }

    return response()->json([
        'message' => 'Plik zapisany',
        'path' => $path,
    ]);
}

    public function all(Request $request) : Response {
        $validated = $request->validate([
            'type' => ['nullable', Rule::enum(DocumentType::class)]
        ]);

        $type = $validated['type'] ?? null;
        $user = $request->user();

        $documents = UserDocument::query()
            ->where('user_id', $user->id)
            ->when($type, fn ($query) => $query->where('document_type', $type))
            ->get();
        
        $resource = DocumentResource::collection($documents)
            ->response();
        return response($resource);

    }

    public function full(UserDocument $document): Response
    {
        $disk = Storage::disk('local');

        // file_name zawiera oryginalną nazwę wraz z rozszerzeniem.
        $path = self::DOCUMENT_DIRECTORY . '/' . $document->file_name;

        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path));
    }

    public function thumbnail(UserDocument $document): Response
    {
        $disk = Storage::disk('local');

        $path = self::THUMBNAIL_DIRECTORY . '/' . $document->file_name . '.webp';

        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path));
    }

    public function destroy(Request $request, UserDocument $document): Response
    {
        // Kandydat może usunąć tylko własny dokument.
        abort_unless(
            $document->user_id === $request->user()->id,
            404
        );

        $disk = Storage::disk('local');

        // Ścieżka oryginalnego pliku.
        $originalPath = $document->file_path ?: (
            self::DOCUMENT_DIRECTORY . '/' . $document->file_name
        );

        // Ścieżka miniatury.
        $thumbnailPath = self::THUMBNAIL_DIRECTORY . '/'
            . $document->file_name . '.webp';

        // Usuń oryginał i miniaturę.
        $disk->delete($originalPath);
        $disk->delete($thumbnailPath);

        // Usuń rekord z bazy danych.
        $document->delete();

        return response()->json([
            'message' => 'Dokument został usunięty.',
        ]);
    }
}
