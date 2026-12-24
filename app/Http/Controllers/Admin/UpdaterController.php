<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SystemUpdateService;
use Illuminate\Http\Request;
use Throwable;

class UpdaterController extends Controller
{
    public function __construct(private SystemUpdateService $updateService)
    {
    }

    public function index()
    {
        $currentVersion = $this->updateService->getCurrentVersion();
        $newVersion = $this->updateService->getAvailableVersion();

        return view('admin.updater.index', compact('currentVersion', 'newVersion'));
    }

    public function update(Request $request)
    {
        try {
            $result = $this->updateService->runUpdate();

            return redirect()->back()
                ->with('success', 'System updated successfully.')
                ->with('output', 'System version updated to: ' . ($result['version'] ?? ''));
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }
}

