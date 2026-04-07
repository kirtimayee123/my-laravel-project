<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceDeliverable;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount('deliverables')->orderBy('order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);
        $data = $request->only(['title', 'icon', 'short_desc', 'full_desc', 'for_whom', 'order']);
        $data['slug'] = Str::slug($request->title);
        $data['is_active'] = $request->has('is_active') ? 1 : 0;
        $data['order'] = $request->order ?? Service::max('order') + 1;
        Service::create($data);
        return redirect()->route('admin.services.index')->with('success', 'Service created!');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);
        $data = array_filter($request->only([
            'title',
            'icon',
            'short_desc',
            'full_desc',
            'for_whom',
            'order'
        ]), fn($value) => !is_null($value));
        $data['slug'] = Str::slug($request->title);
        $data['is_active'] = $request->has('is_active') ? 1 : $service->is_active;
        $service->update($data);
        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service updated!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Service deleted!');
    }

    public function toggle(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        return back()->with('success', 'Service status updated!');
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $i => $id) {
            Service::where('id', $id)->update(['order' => $i + 1]);
        }
        return response()->json(['success' => true]);
    }

    public function addDeliverable(Request $request, Service $service)
    {
        Log::info('addDeliverable called', [
            'service_id' => $service->id,
            'request_all' => $request->all(),
        ]);

        $request->validate(['title' => 'required|string|max:255']);

        try {
            $deliverable = ServiceDeliverable::create([
                'service_id'  => $service->id,
                'title'       => $request->title,
                'description' => $request->description,
                'order'       => ServiceDeliverable::where('service_id', $service->id)->max('order') + 1,
            ]);

            Log::info('Deliverable created', ['deliverable' => $deliverable->toArray()]);

            return response()->json([
                'success'     => true,
                'deliverable' => $deliverable,
            ]);
        } catch (\Exception $e) {
            Log::error('Deliverable creation failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteDeliverable(ServiceDeliverable $deliverable)
    {
        $deliverable->delete();
        return back()->with('success', 'Deliverable deleted!');
    }
}
