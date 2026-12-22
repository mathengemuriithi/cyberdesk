<?php
// # FILE: app/Http/Controllers/CyberServiceController.php
namespace App\Http\Controllers;

use App\Models\{CyberSale, CyberService, DailyReport, Expense, PaymentAccount, ReconciliationEntry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Artisan, Auth};

class CyberServiceController extends Controller
{
    public function index() { return view('services.index', ['services' => CyberService::orderBy('name')->get()]); }
    public function create() { return view('services.form', ['service' => new CyberService(['is_active' => true])]); }
    public function edit(CyberService $service) { return view('services.form', compact('service')); }

    public function store(Request $r) { return $this->save($r, new CyberService); }
    public function update(Request $r, CyberService $service) { return $this->save($r, $service); }

    public function destroy(CyberService $service)
    {
        $service->delete();
        return back()->with('ok', 'Service deleted.');
    }

    private function save(Request $r, CyberService $service)
    {
        $data = $r->validate([
            'name' => 'required|max:255|unique:cyber_services,name,'.($service->id ?? 'NULL'),
            'default_price' => 'required|numeric|min:0|max:99999999',
            'unit' => 'required|in:page,copy,hour,job',
            'category' => 'required|in:print,scan,type,internet,other',
        ]);
        $service->fill($data + ['is_active' => $r->boolean('is_active')])->save();
        return redirect()->route('services.index')->with('ok', 'Service saved.');
    }
}
