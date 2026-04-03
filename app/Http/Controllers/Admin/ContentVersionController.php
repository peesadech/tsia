<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentVersion;
use App\Models\PageSection;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentVersionController extends Controller
{
    protected array $typeMap = [
        'post' => Post::class,
        'section' => PageSection::class,
    ];

    public function index(string $type, int $id): View
    {
        $modelClass = $this->typeMap[$type] ?? abort(404);

        $model = $modelClass::findOrFail($id);

        $versions = ContentVersion::where('versionable_type', $modelClass)
            ->where('versionable_id', $id)
            ->with('admin')
            ->latest()
            ->paginate(20);

        return view('admin.versions.index', compact('versions', 'model', 'type'));
    }

    public function restore(ContentVersion $version): RedirectResponse
    {
        $model = $version->versionable;

        if (!$model) {
            return redirect()->back()->with('error', 'The parent record no longer exists.');
        }

        $field = $version->field_name;
        $oldValue = $version->old_value;

        // Check if the old_value is JSON (translatable field)
        $decoded = json_decode($oldValue, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            // Translatable field: set each locale
            foreach ($decoded as $locale => $value) {
                $model->setTranslation($field, $locale, $value);
            }
            $model->save();
        } else {
            // Plain field
            $model->{$field} = $oldValue;
            $model->save();
        }

        // Log the restore as a new version
        ContentVersion::create([
            'versionable_type' => get_class($model),
            'versionable_id' => $model->id,
            'admin_id' => auth('admin')->id(),
            'field_name' => $field,
            'old_value' => $version->new_value,
            'new_value' => $oldValue,
            'reason' => 'Restored from version #' . $version->id,
        ]);

        return redirect()->back()->with('success', "Field '{$field}' has been restored successfully.");
    }
}
