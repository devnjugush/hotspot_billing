<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;

class HotspotController extends Controller
{
    // Show packages to the user
    public function showPackages()
    {
        $packages = Package::all(); // Fetch all packages from database
        return view('hotspot.packages', compact('packages'));
    }

    // Handle user selection of package
    public function connect(Request $request)
    {
        $packageId = $request->input('package_id');
        $package = Package::findOrFail($packageId);

        // Here you would integrate the payment gateway redirection
        // For now, let's simulate a success redirect
        return redirect()->route('hotspot.success')->with('package', $package);
    }

    // Optional: Success page
    public function success()
    {
        return view('hotspot.success');
    }
}
