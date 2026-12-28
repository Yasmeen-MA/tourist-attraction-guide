<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Site;

class SiteController extends Controller
{
    public function home()
    {
        $heroData = [
            'title' => 'من أخفض بقعة على وجه الأرض ... إلى عنان السماء في رم',
            'subtitle' => 'مرحباً بك في المملكة الأردنية الهاشمية، حيث يلتقي كرم الضيافة بعراقة التاريخ وطبيعة لا مثيل لها.',
            'bg_image' => 'https://plus.unsplash.com/premium_photo-1724754604549-f48d1caab92a?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D'
        ];

        $stats = [
            'sites' => '+100 موقع أثري وسياحي',
            'visitors' => '5 مليون سائح سنوياً',
            'heritage' => '6 مواقع مسجلة في اليونسكو'
        ];

        $dataController = new informationController();
        $allData = $dataController->info();

        $sites = $allData['sites'];
        $tips = $allData['tips'];

        return view('home', compact('heroData', 'stats', 'sites', 'tips'));
    }


    public function index(Request $request)
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Site $site)
    {
        //
    }

    public function edit(Site $site)
{
    return view('sites.edit', compact('site'));
}

   
public function update(Request $request, Site $site)
{
    $validatedData = $request->validate([
        'name' => 'required|string|max:150',
        'region' => 'required|in:north,middle,south',
        'type' => 'required|in:natural,historical,therapeutic',
        'governorate' => 'required|string|max:100',
        'image' => 'nullable|string',
        'description' => 'required|string',
    ], [
        'name.required' => 'اسم الموقع مطلوب.',
        'name.max' => 'اسم الموقع يجب ألا يتجاوز 150 حرفاً.',
        'region.required' => 'يرجى اختيار المنطقة.',
        'region.in' => 'المنطقة المختارة غير صحيحة.',
        'type.required' => 'يرجى اختيار نوع الموقع.',
        'type.in' => 'نوع الموقع المختار غير صحيح.',
        'governorate.required' => 'اسم المحافظة مطلوب.',
        'governorate.max' => 'اسم المحافظة طويل جداً.',
        'description.required' => 'وصف الموقع مطلوب.',
    ]);

    $site->update($validatedData);

    return redirect()
        ->route('sites.index')
        ->with('success', 'تم تحديث بيانات الموقع بنجاح.');
}

public function destroy(Site $site)
{
    $site->delete();

    return redirect()
        ->route('sites.index')
        ->with('success', 'تم حذف الموقع بنجاح.');
}
}
