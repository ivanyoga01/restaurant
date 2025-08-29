<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
  public function index()
  {
    $menuItems = MenuItem::all();
    return view('admin.menu.index', compact('menuItems'));
  }

  public function create()
  {
    return view('admin.menu.create');
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'description' => 'required|string',
      'price' => 'required|numeric|min:0',
      'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Handle image upload
    if ($request->hasFile('image')) {
      $imagePath = $request->file('image')->store('menu_images', 'public');
      $validated['image'] = $imagePath;
    }

    // Handle featured checkbox
    $validated['is_featured'] = $request->has('is_featured');

    MenuItem::create($validated);

    return redirect()->route('admin.menu.index')->with('success', 'Menu item created successfully!');
  }

  public function show(MenuItem $menuItem)
  {
    return view('admin.menu.show', compact('menuItem'));
  }

  public function edit($menuItem)
  {
    $menuItem = MenuItem::find($menuItem);

    return view('admin.menu.edit', compact('menuItem'));
  }

  public function update(Request $request, $menuItem)
  {
    // dd($request);

    $menuItem = MenuItem::find($menuItem);

    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'description' => 'required|string',
      'price' => 'required|numeric|min:0',
      'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Handle image update
    if ($request->hasFile('image')) {
      // Delete old image if exists
      if ($menuItem->image) {
        Storage::disk('public')->delete($menuItem->image);
      }

      $imagePath = $request->file('image')->store('menu_images', 'public');
      $validated['image'] = $imagePath;
    }

    // Handle featured checkbox
    $validated['is_featured'] = $request->has('is_featured');

    $menuItem->update($validated);

    return redirect()->route('admin.menu.index')->with('success', 'Menu item updated successfully!');
  }

  public function destroy(MenuItem $menuItem)
  {
    // Delete associated image
    if ($menuItem->image) {
      Storage::disk('public')->delete($menuItem->image);
    }

    $menuItem->delete();

    return redirect()->route('admin.menu.index')->with('success', 'Menu item deleted successfully!');
  }
}
