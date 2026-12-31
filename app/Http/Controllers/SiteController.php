<?php

namespace App\Http\Controllers;
use App\Models\Site;
use Illuminate\Http\Request;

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

      $sites = collect($allData['sites'])
    ->map(function ($site) {
        $dbSite = Site::where('name', $site['name'])->first();

        if (!$dbSite) {
            return null;
        }

        $site['id'] = $dbSite->id;
        return $site;
    })
    ->filter()
    ->values()
    ->all();
        $tips = $allData['tips'];

        return view('home', compact('heroData', 'stats', 'sites', 'tips'));
    }


    public function index(Request $request)
    {
        //
    }

    public function create()
{
    return view('sites.create');
}

    
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:150',
        'region' => 'required|in:north,middle,south',
        'type' => 'required|in:natural,historical,therapeutic',
        'governorate' => 'required|string|max:100',
        'image' => 'nullable|url',
        'description' => 'required|string',
    ]);

    Site::create($validated);

    return redirect()->route('sites.index')
        ->with('success', 'تمت إضافة الموقع السياحي بنجاح');
}


    public function show(Site $site)
    {
        //
    }

    public function edit(Site $site)
    {
        //
    }

    public function update(Request $request, Site $site)
    {
        //
    }

    public function destroy(Site $site)
    {
        //
    }
}
