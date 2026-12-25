<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class cofeController extends Controller
{


    private function items()
    {
        return [
            1 => ['name' => 'قهوة عربية',   'description' => 'قهوة عربية محمّصة على الطريقة التقليدية مع الهيل.', 'price' => 10, 'category' => 'مشروبات ساخنة'],
            2 => ['name' => 'لاتيه',        'description' => 'إسبريسو مع حليب مبخّر ورغوة ناعمة.',              'price' => 14, 'category' => 'مشروبات ساخنة'],
            3 => ['name' => 'آيس كوفي',     'description' => 'قهوة باردة مع ثلج وحليب، منعشة في الصيف.',        'price' => 15, 'category' => 'مشروبات باردة'],
            4 => ['name' => 'شاي بالنعناع', 'description' => 'شاي أسود مع أوراق نعناع طازجة.',                   'price' => 7,  'category' => 'مشروبات ساخنة'],
            5 => ['name' => 'تشيزكيك',      'description' => 'قطعة تشيزكيك كريمية مع صوص التوت.',                'price' => 60, 'category' => 'حلويات'],
        ];
    }


    public function index()
    {
        // if(!empty($this->items())){

    return view('Product',['product'=> $this->items()]);
        // }else{
        //     return "حدث خطالا يوجد عناصر حاليا  ";
        // }

    
    }

    
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $product=$this->items();
        if(!isset($product[$id])){
            abort(404);
        }
        return view('show-Product', ['products' => $product[$id]]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
