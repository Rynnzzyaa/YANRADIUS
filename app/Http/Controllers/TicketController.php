<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Pop;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', 'all');

        $tickets = Ticket::with(['pop', 'customer'])
            ->when($category !== 'all', fn ($q) => $q->where('category', $category))
            ->latest()
            ->get();

        return view('tickets.index', [
            'pageTitle' => 'Tiket Gangguan, PSB & Helpdesk',
            'tickets' => $tickets,
            'pops' => Pop::orderBy('name')->get(),
            'customers' => Customer::orderBy('name')->get(),
            'category' => $category,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pop_id' => ['required', 'exists:pops,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:180'],
            'category' => ['required', 'in:gangguan,psb,billing,abuse'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'assignee' => ['nullable', 'string', 'max:80'],
        ]);

        $prefix = $data['category'] === 'psb' ? 'PSB' : 'TKT';
        $data['ticket_code'] = $prefix . '-' . random_int(3000, 9999);
        $data['status'] = $data['category'] === 'psb' ? 'scheduled' : 'open';

        Ticket::create($data);

        return back()->with('success', "Tiket {$data['ticket_code']} berhasil dibuat.");
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,scheduled,resolved'],
        ]);

        $ticket->update($data);

        return back()->with('success', "Status tiket {$ticket->ticket_code} diperbarui menjadi {$data['status']}.");
    }
}
