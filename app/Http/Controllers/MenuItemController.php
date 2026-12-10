<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\Session\Store;

class MenuItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menuItems = MenuItem::with('section')->get();

        return view('menuitems.index', ['menuItems' => $menuItems]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('menuitems.create', ['sections' => Section::orderBy('name')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMenuItemRequest $request)
    {
        $data = $request->validated();
        MenuItem::create($data);

        return redirect()->route('menuitems.index')->with('success', 'Menu item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MenuItem $menuItem)
    {
        return view('menuitems.show', ['menuItem' => $menuItem]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MenuItem $menuItem)
    {
        return view('menuitems.edit', ['menuItem' => $menuItem, 'sections' => Section::orderBy('name')->get()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem)
    {
        $data = $request->validated();
        $menuItem->update($data);

        return redirect()->route('menuitems.index')->with('success', 'Menu item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();

        return redirect()->route('menuitems.index')->with('success', 'Menu item deleted successfully.');
    }
}
