<?php
namespace App\Http\Controllers;

use IlluminateHttp\PDF;
use App\Models\Category;
use App\Models\Image;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


//admin function

class AdminController extends Controller
{
    public function admincategory()
    {

        $categories = Category::whereNull('parent_id')->orWhere('parent_id', 0)->get();
        return view('admin.category', compact('categories'));
    }

    public function storecategory(Request $request)
    {

        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'parent_id' => 'required|integer',
        ]);


        Category::create([
            'category_name' => $validated['category_name'],
            'parent_id' => $validated['parent_id'],
        ]);

        return redirect()->route('admin.category')->with('success', 'Category created successfully!');
    }


    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit_category', compact('category'));
    }


    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->category_name = $request->category_name;
        $category->save();

        return redirect()->route('admin.category')->with('success', 'Category updated successfully.');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $this->deleteSubCategories($category);
        $category->delete();

        return redirect()->route('admin.category')->with('success', 'Category deleted successfully.');
    }

    protected function deleteSubCategories(Category $category)
    {
        foreach ($category->subCategories ?? [] as $subCategory) {
            $this->deleteSubCategories($subCategory);
            $subCategory->delete();
        }
    }


    // Admin sub category function 

    public function subCategory($id)
    {
        $mainCategory = Category::findOrFail($id);
        $subCategories = Category::where('parent_id', $id)->get();
        return view('admin.sub_category', compact('mainCategory', 'subCategories'));
    }


    public function storeSubCategory(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'subcategory_name' => 'required|string|max:255',

        ]);

        Category::create([
            'category_name' => $request->subcategory_name,
            'parent_id' => $request->category_id,

        ]);

        return redirect()->route('admin.adminsubcategory', ['id' => $request->category_id])->with('success', 'Subcategory added successfully!');
    }


    public function editSubCategory($id)
    {
        $subCategory = Category::findOrFail($id);
        $mainCategory = Category::findOrFail($subCategory->parent_id);
        return view('admin.edit_subcategory', compact('subCategory', 'mainCategory'));
    }

    public function updateSubCategory(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $subCategory = Category::findOrFail($id);
        $subCategory->category_name = $request->category_name;
        $subCategory->save();

        return redirect()->route('admin.adminsubcategory', ['id' => $subCategory->parent_id])->with('success', 'Subcategory updated successfully.');
    }



    public function deleteSubCategory($id)
    {
        $subCategory = Category::findOrFail($id);
        $parentId = $subCategory->parent_id;
        $subCategory->delete();

        return redirect()->route('admin.adminsubcategory', ['id' => $parentId])->with('success', 'Subcategory deleted successfully.');
    }

    //Admin File Uplorded function

    public function showAddImageForm($id)
    {
        $subcategory = Category::findOrFail($id);
        return view('admin.add_image', compact('subcategory'));
    }

    public function uploadImage(Request $request, $id)
    {
        $subcategory = Category::find($id); // id of the subcategory

        if (!$subcategory || $subcategory->parent_id == 0) {
            return redirect()->back()->with('error', 'Invalid subcategory.');
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('asset/images'), $filename);

                Image::create([
                    'subcategory_id' => $subcategory->id,
                    'filename' => $filename,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Images uploaded successfully!');
    }


    public function deleteImage($id)
    {

        $image = DB::table('images')->where('id', $id)->first();

        if (!$image) {
            return redirect()->back()->with('error', 'File not found.');
        }

        $subcategoryId = $image->subcategory_id;


        $filePath = public_path('asset/images/' . $image->filename);
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        DB::table('images')->where('id', $id)->delete();

        return redirect()->route('adminadd.filecategory', ['id' => $subcategoryId])
            ->with('success', 'File deleted successfully.');
    }

    public function viewFileCategory($id)
    {
        $subcategory = Category::findOrFail($id);

        if ($subcategory->parent_id == 0) {
            return redirect()->back()->with('error', 'This is a main category, not a subcategory.');
        }

        $images = Image::where('subcategory_id', $subcategory->id)->get();


        return view('admin.view_image', compact('subcategory', 'images'));
    }


    //admin inventory system function

    public function admininventory()
{
    $inventories = Inventory::all(); 
    return view('admin.inventory', compact('inventories'));
}

    public function storeinventory(Request $request)
    {
        $validated = $request->validate([
            'office_name' => 'required|string|max:255',
            'inventory_type' => 'required|string|max:255',
            'inventory_name' => 'required|string|max:255',
            'user_name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:1',
            'use_status' => 'required|string|max:255',
        ]);

        Inventory::create([
            'office_name' => $request->office_name,
            'inventory_type' => $request->inventory_type,
            'inventory_name' => $request->inventory_name,
            'user_name' => $request->user_name,
            'quantity' => $request->quantity,
            'use_status' => $request->use_status, 
        ]);
        

        // return redirect()->route('admin.inventory')->with('success', 'Inventory created successfully!');
        return redirect()->route('admin.inventory')->with('success', 'Category created successfully!');

    }

public function editInventory($id)
{
    $inventory = Inventory::findOrFail($id);
    return view('admin.edit_inventory', compact('inventory'));
}

public function updateInventory(Request $request, $id)
{
    $request->validate([
        'office_name' => 'required|string|max:255',
        'inventory_type' => 'required|string|max:255',
        'inventory_name' => 'required|string|max:255',
        'user_name' => 'required|string|max:255',
        'quantity' => 'required|integer|min:1',
        'use_status' => 'required|string|max:255',
    ]);

    $inventory = Inventory::findOrFail($id);
    $inventory->office_name = $request->office_name;
    $inventory->inventory_type = $request->inventory_type;
    $inventory->inventory_name = $request->inventory_name;
    $inventory->user_name = $request->user_name;
    $inventory->quantity = $request->quantity;
    $inventory->use_status = $request->use_status;
    $inventory->save();

    return redirect()->route('admin.inventory')->with('success', 'Inventory updated successfully.');
}


}