<?php

namespace App\Livewire\Trader;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AddProduct extends Component
{
    use WithFileUploads;

    // تعريف الخصائص المرتبطة بحقول الـ Form
    public $name;
    public $description;
    public $price;
    public $discount_price;
    public $stock;
    public $cover_image;    
    public $status = 'active';
    // قواعد التحقق الصارمة (Validation Rules)
    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'discount_price' => 'nullable|numeric|min:0|lt:price',
        'stock' => 'required|integer|min:0',
        'cover_image' => 'required|image|max:2048', // 2MB max
        'status' => 'required|in:active,draft,out_of_stock',
    ];  

    public function save()
    {
        $this->validate();

        $imagePath = null;
        if ($this->cover_image) {
            // تخزين الصورة في مجلد products داخل القرص العام
            $imagePath = $this->cover_image->store('products', 'public');
        }

        // إنشاء المنتج بربطه التلقائي بمعرف التاجر الحالي (user_id)
        Product::create([
            'user_id' => Auth::id(),
            'shop_id' => Auth::user()->shop?->id ?? null, // جلب id المتجر إن وجد، أو تركه null مؤقتاً
            'name' => $this->name,
            'slug' => Str::slug($this->name) . '-' . time(), // توليد slug فريد تلقائياً لمنع التكرار
            'description' => $this->description,
            'price' => $this->price,
            'discount_price' => $this->discount_price,
            'stock' => $this->stock,
            'cover_image' => $imagePath,
            'status' => $this->stock == 0 ? 'out_of_stock' : $this->status, // تغيير الحالة تلقائياً للمخزن الصفري
        ]);

        // إطلاق رسالة نجاح منبثقة وإعادة تعيين الحقول
        session()->flash('message', 'تم إضافة المنتج بنجاح وإدراجه في المخزن الخاص بك!');
        $this->reset(['name', 'description', 'price', 'discount_price', 'stock', 'cover_image', 'status']);
    }

    public function render()
    {
        return view('livewire.trader.add-product');
    }
}
