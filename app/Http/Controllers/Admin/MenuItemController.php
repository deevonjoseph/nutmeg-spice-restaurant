<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Create, edit and delete the dishes on the menu.
 *
 * Validation happens before every write, and the dish is always attached to
 * a category that exists. Photographs are chosen from the files already in
 * public/images rather than uploaded, which keeps the server free of files
 * this form could otherwise put there.
 */
class MenuItemController extends Controller
{
    /**
     * Every dish, grouped by the section it belongs to.
     */
    public function index(): View
    {
        return view('admin.menu.index', [
            'categories' => Category::withCount('menuItems')->orderBy('position')->get(),
            'items' => MenuItem::with('category')->orderBy('position')->orderBy('name')->get(),
            'images' => $this->imageOptions(),
        ]);
    }

    /**
     * The form for a new dish.
     */
    public function create(): View
    {
        return view('admin.menu.form', [
            'item' => new MenuItem(['is_available' => true, 'position' => 1]),
            'categories' => Category::orderBy('position')->get(),
            'images' => $this->imageOptions(),
            'action' => route('admin.menu.store'),
            'method' => 'POST',
            'heading' => 'Add a dish',
            'submitLabel' => 'Add dish',
        ]);
    }

    /**
     * Store a new dish.
     */
    public function store(Request $request): RedirectResponse
    {
        $item = MenuItem::create($this->validated($request));

        return redirect()->route('admin.menu.index')
            ->with('status', $item->name.' was added to the menu.');
    }

    /**
     * The form for an existing dish, pre-filled.
     */
    public function edit(MenuItem $menuItem): View
    {
        return view('admin.menu.form', [
            'item' => $menuItem,
            'categories' => Category::orderBy('position')->get(),
            'images' => $this->imageOptions(),
            'action' => route('admin.menu.update', $menuItem),
            'method' => 'PUT',
            'heading' => 'Edit '.$menuItem->name,
            'submitLabel' => 'Save changes',
        ]);
    }

    /**
     * Save the changes to an existing dish.
     */
    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update($this->validated($request));

        return redirect()->route('admin.menu.index')
            ->with('status', $menuItem->name.' was updated.');
    }

    /**
     * Remove a dish from the menu.
     */
    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $name = $menuItem->name;
        $menuItem->delete();

        return redirect()->route('admin.menu.index')
            ->with('status', $name.' was removed from the menu.');
    }

    /**
     * Validate the form and return the columns that may be written.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999'],
            'image' => ['nullable', 'string', Rule::in($this->imageOptions())],
            'position' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        // A checkbox that is left clear is not sent at all, so it has to be
        // read explicitly; the empty description becomes an empty string
        // rather than null, which the column does not allow.
        $data['is_available'] = $request->boolean('is_available');
        $data['description'] = $data['description'] ?? '';

        return $data;
    }

    /**
     * The photographs a dish can be given: the image files already shipped
     * with the site, by file name.
     *
     * @return list<string>
     */
    private function imageOptions(): array
    {
        return collect(scandir(public_path('images')))
            ->filter(fn (string $file): bool => (bool) preg_match('/\.(jpe?g|png|webp|svg)$/i', $file))
            ->sort()
            ->values()
            ->all();
    }
}
