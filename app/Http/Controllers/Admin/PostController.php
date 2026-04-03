<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Admin;
use App\Models\ContentVersion;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'status', 'author']);

        $sort = $request->get('sort', 'newest');

        $posts = Post::with(['category', 'author'])
            ->filter($filters)
            ->when($sort === 'newest', fn($q) => $q->latest())
            ->when($sort === 'oldest', fn($q) => $q->oldest())
            ->when($sort === 'published', fn($q) => $q->latest('published_at'))
            ->paginate(12)
            ->withQueryString();

        $categories = PostCategory::orderBy('name')->get();
        $authors = Admin::orderBy('name')->get();

        return view('admin.posts.index', compact('posts', 'categories', 'authors', 'filters', 'sort'));
    }

    public function create(): View
    {
        $categories = PostCategory::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $authors = Admin::orderBy('name')->get();

        return view('admin.posts.create', compact('categories', 'tags', 'authors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title.en' => 'required|string|max:255',
            'title.th' => 'nullable|string|max:255',
            'summary.en' => 'nullable|string|max:500',
            'summary.th' => 'nullable|string|max:500',
            'content.en' => 'nullable|string',
            'content.th' => 'nullable|string',
            'featured_image' => 'nullable|image|max:5120',
            'gallery_images.*' => 'nullable|image|max:5120',
            'category_id' => 'nullable|exists:post_categories,id',
            'status' => ['required', Rule::in(['draft', 'scheduled', 'published', 'archived'])],
            'published_at' => 'nullable|date',
            'seo_title.en' => 'nullable|string|max:255',
            'seo_title.th' => 'nullable|string|max:255',
            'seo_description.en' => 'nullable|string|max:500',
            'seo_description.th' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $title = $validated['title'];
        $slug = $this->generateUniqueSlug($title['en']);

        $data = [
            'title' => ['en' => $title['en'], 'th' => $title['th'] ?? ''],
            'slug' => $slug,
            'summary' => ['en' => $validated['summary']['en'] ?? '', 'th' => $validated['summary']['th'] ?? ''],
            'content' => ['en' => $validated['content']['en'] ?? '', 'th' => $validated['content']['th'] ?? ''],
            'category_id' => $validated['category_id'] ?? null,
            'status' => $validated['status'],
            'published_at' => $validated['published_at'] ?? ($validated['status'] === 'published' ? now() : null),
            'seo_title' => ['en' => $validated['seo_title']['en'] ?? '', 'th' => $validated['seo_title']['th'] ?? ''],
            'seo_description' => ['en' => $validated['seo_description']['en'] ?? '', 'th' => $validated['seo_description']['th'] ?? ''],
            'meta_keywords' => $validated['meta_keywords'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $validated['is_featured'] ?? false,
            'author_id' => auth('admin')->id(),
            'created_by' => auth('admin')->id(),
        ];

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = Storage::disk('public')->put('posts', $request->file('featured_image'));
        }

        if ($request->hasFile('gallery_images')) {
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = Storage::disk('public')->put('posts/gallery', $image);
            }
            $data['gallery_images'] = $galleryPaths;
        }

        $post = Post::create($data);

        if (!empty($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        Activity::log('created', $post, "Created post: {$post->getTranslation('title', 'en')}");

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function show(Post $post): View
    {
        $post->load(['category', 'author', 'tags', 'versions.admin']);

        return view('admin.posts.show', compact('post'));
    }

    public function edit(Post $post): View
    {
        $post->load('tags');
        $categories = PostCategory::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $authors = Admin::orderBy('name')->get();

        return view('admin.posts.edit', compact('post', 'categories', 'tags', 'authors'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate([
            'title.en' => 'required|string|max:255',
            'title.th' => 'nullable|string|max:255',
            'summary.en' => 'nullable|string|max:500',
            'summary.th' => 'nullable|string|max:500',
            'content.en' => 'nullable|string',
            'content.th' => 'nullable|string',
            'featured_image' => 'nullable|image|max:5120',
            'gallery_images.*' => 'nullable|image|max:5120',
            'category_id' => 'nullable|exists:post_categories,id',
            'status' => ['required', Rule::in(['draft', 'scheduled', 'published', 'archived'])],
            'published_at' => 'nullable|date',
            'seo_title.en' => 'nullable|string|max:255',
            'seo_title.th' => 'nullable|string|max:255',
            'seo_description.en' => 'nullable|string|max:500',
            'seo_description.th' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
            'is_featured' => 'nullable|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $title = $validated['title'];

        // Track version history for key fields
        $this->trackVersionChanges($post, $validated);

        $data = [
            'title' => ['en' => $title['en'], 'th' => $title['th'] ?? ''],
            'summary' => ['en' => $validated['summary']['en'] ?? '', 'th' => $validated['summary']['th'] ?? ''],
            'content' => ['en' => $validated['content']['en'] ?? '', 'th' => $validated['content']['th'] ?? ''],
            'category_id' => $validated['category_id'] ?? null,
            'status' => $validated['status'],
            'published_at' => $validated['published_at'] ?? ($validated['status'] === 'published' && $post->status !== 'published' ? now() : $post->published_at),
            'seo_title' => ['en' => $validated['seo_title']['en'] ?? '', 'th' => $validated['seo_title']['th'] ?? ''],
            'seo_description' => ['en' => $validated['seo_description']['en'] ?? '', 'th' => $validated['seo_description']['th'] ?? ''],
            'meta_keywords' => $validated['meta_keywords'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_featured' => $validated['is_featured'] ?? false,
            'updated_by' => auth('admin')->id(),
        ];

        // Regenerate slug only if English title changed
        if ($title['en'] !== $post->getTranslation('title', 'en')) {
            $data['slug'] = $this->generateUniqueSlug($title['en'], $post->id);
        }

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $data['featured_image'] = Storage::disk('public')->put('posts', $request->file('featured_image'));
        }

        if ($request->hasFile('gallery_images')) {
            // Delete old gallery images
            if ($post->gallery_images) {
                foreach ($post->gallery_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $galleryPaths[] = Storage::disk('public')->put('posts/gallery', $image);
            }
            $data['gallery_images'] = $galleryPaths;
        }

        $post->update($data);

        $post->tags()->sync($validated['tags'] ?? []);

        Activity::log('updated', $post, "Updated post: {$post->getTranslation('title', 'en')}");

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->getTranslation('title', 'en');

        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        if ($post->gallery_images) {
            foreach ($post->gallery_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        Activity::log('deleted', $post, "Deleted post: {$title}");

        $post->tags()->detach();
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    public function duplicate(Post $post): RedirectResponse
    {
        $newPost = $post->replicate(['slug', 'published_at', 'created_by', 'updated_by']);

        $titleEn = $post->getTranslation('title', 'en') . ' (Copy)';
        $titleTh = $post->getTranslation('title', 'th');
        if ($titleTh) {
            $titleTh .= ' (Copy)';
        }

        $newPost->title = ['en' => $titleEn, 'th' => $titleTh];
        $newPost->slug = $this->generateUniqueSlug($titleEn);
        $newPost->status = 'draft';
        $newPost->published_at = null;
        $newPost->created_by = auth('admin')->id();
        $newPost->save();

        $newPost->tags()->sync($post->tags->pluck('id'));

        Activity::log('created', $newPost, "Duplicated post: {$titleEn}");

        return redirect()
            ->route('admin.posts.edit', $newPost)
            ->with('success', 'Post duplicated successfully.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['publish', 'draft', 'delete'])],
            'ids' => 'required|array',
            'ids.*' => 'exists:posts,id',
        ]);

        $posts = Post::whereIn('id', $validated['ids'])->get();

        switch ($validated['action']) {
            case 'publish':
                foreach ($posts as $post) {
                    $post->update([
                        'status' => 'published',
                        'published_at' => $post->published_at ?? now(),
                        'updated_by' => auth('admin')->id(),
                    ]);
                    Activity::log('published', $post, "Bulk published post: {$post->getTranslation('title', 'en')}");
                }
                $message = count($posts) . ' post(s) published successfully.';
                break;

            case 'draft':
                foreach ($posts as $post) {
                    $post->update([
                        'status' => 'draft',
                        'updated_by' => auth('admin')->id(),
                    ]);
                    Activity::log('updated', $post, "Bulk set to draft: {$post->getTranslation('title', 'en')}");
                }
                $message = count($posts) . ' post(s) set to draft successfully.';
                break;

            case 'delete':
                foreach ($posts as $post) {
                    if ($post->featured_image) {
                        Storage::disk('public')->delete($post->featured_image);
                    }
                    if ($post->gallery_images) {
                        foreach ($post->gallery_images as $image) {
                            Storage::disk('public')->delete($image);
                        }
                    }
                    Activity::log('deleted', $post, "Bulk deleted post: {$post->getTranslation('title', 'en')}");
                    $post->tags()->detach();
                    $post->delete();
                }
                $message = count($posts) . ' post(s) deleted successfully.';
                break;
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', $message);
    }

    /**
     * Generate a unique slug from the given title.
     */
    private function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (Post::where('slug', $slug)->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Compare old vs new values for key fields and create ContentVersion records.
     */
    private function trackVersionChanges(Post $post, array $validated): void
    {
        $adminId = auth('admin')->id();

        $trackedFields = [
            'title' => ['en' => $validated['title']['en'], 'th' => $validated['title']['th'] ?? ''],
            'content' => ['en' => $validated['content']['en'] ?? '', 'th' => $validated['content']['th'] ?? ''],
            'status' => $validated['status'],
        ];

        foreach ($trackedFields as $field => $newValue) {
            if (in_array($field, $post->translatable)) {
                $oldValue = $post->getTranslations($field);
            } else {
                $oldValue = $post->getAttribute($field);
            }

            if ($oldValue != $newValue) {
                ContentVersion::create([
                    'versionable_type' => Post::class,
                    'versionable_id' => $post->id,
                    'admin_id' => $adminId,
                    'field_name' => $field,
                    'old_value' => is_array($oldValue) ? json_encode($oldValue) : $oldValue,
                    'new_value' => is_array($newValue) ? json_encode($newValue) : $newValue,
                ]);
            }
        }
    }
}
