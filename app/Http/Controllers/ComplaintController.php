<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    /**
     * Display a listing of complaints
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $complaints = Complaint::with('user', 'order')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } else {
            // Customer melihat komplain mereka sendiri
            $complaints = Complaint::where('user_id', $user->id)
                ->with('order')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('complaints.index', compact('complaints'));
    }

    /**
     * Show the form for creating a new complaint
     */
    public function create()
    {
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return back()->with('error', 'Hanya customer yang bisa membuat komplain!');
        }

        // Get delivered orders
        $orders = Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->with('store')
            ->get();

        if ($orders->isEmpty()) {
            return back()->with('error', 'Anda tidak memiliki pesanan yang sudah diterima!');
        }

        return view('complaints.create', compact('orders'));
    }

    /**
     * Store a newly created complaint
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'customer') {
            return back()->with('error', 'Hanya customer yang bisa membuat komplain!');
        }

        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Check if order belongs to user
        $order = Order::find($validated['order_id']);
        if ($order->user_id !== $user->id) {
            return back()->with('error', 'Anda tidak berhak membuat komplain untuk pesanan ini!');
        }

        // Check if already has complaint
        if ($order->complaint) {
            return back()->with('error', 'Pesanan ini sudah memiliki komplain!');
        }

        $validated['user_id'] = $user->id;
        $validated['status'] = 'open';

        Complaint::create($validated);

        return redirect()->route('complaints.index')
            ->with('success', 'Komplain berhasil dibuat!');
    }

    /**
     * Show complaint detail
     */
    public function show(Complaint $complaint)
    {
        $user = Auth::user();

        // Authorization
        if ($user->role === 'customer' && $user->id !== $complaint->user_id) {
            return back()->with('error', 'Anda tidak berhak melihat komplain ini!');
        }

        $complaint->load('user', 'order.store', 'order.items.product');

        return view('complaints.show', compact('complaint'));
    }

    /**
     * Respond to complaint
     */
    public function respond(Request $request, Complaint $complaint)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return back()->with('error', 'Hanya admin yang bisa merespons komplain!');
        }

        if ($complaint->status === 'closed') {
            return back()->with('error', 'Komplain ini sudah ditutup!');
        }

        $validated = $request->validate([
            'admin_response' => 'required|string',
        ]);

        $complaint->update([
            'status' => 'in_review',
            'admin_response' => $validated['admin_response'],
        ]);

        return back()->with('success', 'Respons berhasil dikirim!');
    }

    /**
     * Resolve complaint
     */
    public function resolve(Request $request, Complaint $complaint)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return back()->with('error', 'Hanya admin yang bisa menyelesaikan komplain!');
        }

        if ($complaint->status === 'closed') {
            return back()->with('error', 'Komplain ini sudah ditutup!');
        }

        $validated = $request->validate([
            'admin_response' => 'required|string',
        ]);

        $complaint->update([
            'status' => 'resolved',
            'admin_response' => $validated['admin_response'],
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Komplain berhasil diselesaikan!');
    }

    /**
     * Close complaint
     */
    public function close(Complaint $complaint)
    {
        $user = Auth::user();

        if ($user->role === 'customer' && $user->id !== $complaint->user_id) {
            return back()->with('error', 'Anda tidak berhak menutup komplain ini!');
        } elseif ($user->role !== 'admin' && $user->role !== 'customer') {
            return back()->with('error', 'Anda tidak berhak menutup komplain!');
        }

        $complaint->update(['status' => 'closed']);

        return back()->with('success', 'Komplain berhasil ditutup!');
    }
}
