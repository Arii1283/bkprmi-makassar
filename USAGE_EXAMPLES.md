# News Model Usage Examples

## Basic Usage

### Creating News
```php
use App\Models\News;

$news = News::create([
    'title' => 'Judul Berita Baru',
    'content' => 'Konten berita...',
    'status' => 'draft',
    'user_id' => auth()->id(),
]);
// Slug akan otomatis dibuat dari title
```

### Displaying Status Badge

#### Option 1: Using Component (Recommended)
```blade
{{-- In your Blade view --}}
<x-status-badge :status="$news->status" />

{{-- With custom class --}}
<x-status-badge :status="$news->status" class="fs-6" />
```

#### Option 2: Using Model Methods
```php
// Get status text
echo $news->status_badge; // Returns: "Published", "Draft", or "Unknown"

// Get status class for custom styling
echo $news->status_badge_class; // Returns: "bg-success", "bg-warning", or "bg-secondary"

// Render complete HTML badge
echo $news->renderStatusBadge();
```

### Scopes for Filtering

```php
// Get only published news
$publishedNews = News::published()->get();

// Get only draft news
$draftNews = News::draft()->get();

// Get latest published news
$latestNews = News::published()
    ->latest('published_at')
    ->take(6)
    ->get();
```

### Accessor Methods

```php
// Get excerpt (first 150 characters)
echo $news->excerpt;

// Get image URL
echo $news->image_url; // Returns storage path or default image

// Check if actually published
if ($news->isActuallyPublished()) {
    echo "This news is live!";
}
```

### Relationships

```php
// Get the author
$author = $news->user;

// Get news with author
$newsWithAuthor = News::with('user')->find($id);
```

## Best Practices

1. **Always use scopes** for filtering published/draft news
2. **Use the component** for status badges instead of raw HTML
3. **Leverage accessors** for computed properties
4. **Use relationships** to avoid N+1 queries

## Example Controller Usage

```php
public function index()
{
    $news = News::with('user')
        ->published()
        ->latest('published_at')
        ->paginate(10);
    
    return view('news.index', compact('news'));
}

public function show(News $news)
{
    if (!$news->isActuallyPublished()) {
        abort(404);
    }
    
    return view('news.show', compact('news'));
}
```
