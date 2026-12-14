<?php

namespace App\Http\Controllers;

use App\Models\NocIncident;
use App\Models\Pop;
use App\Models\Radacct;
use App\Models\Radpostauth;
use App\Services\RadiusService;
use Illuminate\Http\Request;

class NocController extends Controller
{
    public function __construct(protected RadiusService $radiusService) {}

    public function index()
    {
        return view('noc.index', [
            'pageTitle' => 'Konsol NOC & Sesi RADIUS',
            'incidents' => NocIncident::with('pop')->latest('started_at')->get(),
            'activeSessions' => Radacct::whereNull('acctstoptime')->latest('acctstarttime')->limit(50)->get(),
            'authLogs' => Radpostauth::latest('authdate')->limit(30)->get(),
            'pops' => Pop::orderBy('name')->get(),
        ]);
    }

    public function storeIncident(Request $request)
    {
        $data = $request->validate([
            'pop_id' => ['nullable', 'exists:pops,id'],
            'title' => ['required', 'string', 'max:200'],
            'affected_node' => ['required', 'string', 'max:80'],
            'impacted_customers' => ['required', 'integer', 'min:0'],
            'severity' => ['required', 'in:warning,critical'],
        ]);

        $data['status'] = 'active';
        $data['started_at'] = now();
        NocIncident::create($data);

        return back()->with('success', 'Insiden NOC baru dipublikasikan ke banner peringatan.');
    }

    public function resolveIncident(NocIncident $incident)
    {
        $incident->update(['status' => 'resolved', 'resolved_at' => now()]);
        return back()->with('success', "Insiden '{$incident->affected_node}' ditandai selesai.");
    }

    public function disconnectSession(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:64'],
            'nas_ip' => ['nullable', 'string', 'max:45'],
            'session_id' => ['nullable', 'string', 'max:64'],
        ]);

        $res = $this->radiusService->disconnectUser($data['username'], $data['nas_ip'] ?? null, $data['session_id'] ?? null);
        return back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
