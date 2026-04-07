<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
    use Illuminate\Support\Facades\Storage;


class ClientController extends Controller
{
    public function index() {
        $clients = Client::orderBy('category')->orderBy('order')->get();
        return view('admin.clients.index', compact('clients'));
    }

    public function create() {
        return view('admin.clients.create');
    }

    public function store(Request $request) {
        $request->validate(['name' => 'required|string|max:255']);
        $data = $request->only(['name','icon','category','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $request->order ?? Client::max('order') + 1;
        if ($request->hasFile('logo_image')) {
            $data['logo_image'] = $request->file('logo_image')->store('uploads/clients', 'public');
        }
        Client::create($data);
        return redirect()->route('admin.clients.index')->with('success', 'Client added!');
    }

    public function edit(Client $client) {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client) {
        $request->validate(['name' => 'required|string|max:255']);
        $data = $request->only(['name','icon','category','order']);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        if ($request->hasFile('logo_image')) {
            $data['logo_image'] = $request->file('logo_image')->store('uploads/clients', 'public');
        }
        $client->update($data);
        return redirect()->route('admin.clients.index')->with('success', 'Client updated!');
    }


    public function destroy(Client $client)
    {
        if ($client->logo_image) {
            Storage::disk('public')->delete($client->logo_image);
        }
        $client->delete();
        return back()->with('success', 'Client deleted!');
    }

    public function toggle(Client $client) {
        $client->update(['is_active' => !$client->is_active]);
        return back()->with('success', 'Status updated!');
    }

    public function reorder(Request $request) {
        foreach ($request->order as $i => $id) {
            Client::where('id', $id)->update(['order' => $i + 1]);
        }
        return response()->json(['success' => true]);
    }
}
