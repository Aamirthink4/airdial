<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\CustomSoftware;
use App\Models\Technology;
use App\Models\DevelopmentProcess;
use App\Models\Benefit;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Store Slider
    public function storeSlider(Request $request)
    {
        $validated = $request->validate([
            'slider_title.*' => 'required|string|max:255',
            'slider_description.*' => 'required|string|max:255',
            'slider_image.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        foreach ($request->slider_title as $index => $title) {
            $slider = new Slider();
            $slider->title = $title;
            $slider->description = $request->slider_description[$index];

            if ($request->hasFile('slider_image') && $request->file('slider_image')[$index]) {
                $image = $request->file('slider_image')[$index];
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/sliders'), $imageName);
                $slider->image = $imageName;
            }

            $slider->save();
        }

        return redirect()->back()->with('success', 'Slider saved successfully!');
    }

    // Store Custom Software Solutions
    public function storeCustomSoftware(Request $request)
    {
        $validated = $request->validate([
            'custom_software_title.*' => 'required|string|max:255',
            'custom_software_description.*' => 'required|string|max:255',
            'custom_software_image.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        foreach ($request->custom_software_title as $index => $title) {
            $software = new CustomSoftware();
            $software->title = $title;
            $software->description = $request->custom_software_description[$index];

            if ($request->hasFile('custom_software_image') && $request->file('custom_software_image')[$index]) {
                $image = $request->file('custom_software_image')[$index];
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/custom-software'), $imageName);
                $software->image = $imageName;
            }

            $software->save();
        }

        return redirect()->back()->with('success', 'Custom Software Solutions saved successfully!');
    }

    // Store Technology
    public function storeTechnology(Request $request)
    {
        $validated = $request->validate([
            'technology_title.*' => 'required|string|max:255',
            'technology_image.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        foreach ($request->technology_title as $index => $title) {
            $technology = new Technology();
            $technology->title = $title;

            if ($request->hasFile('technology_image') && $request->file('technology_image')[$index]) {
                $image = $request->file('technology_image')[$index];
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/technology'), $imageName);
                $technology->image = $imageName;
            }

            $technology->save();
        }

        return redirect()->back()->with('success', 'Technology saved successfully!');
    }

    // Store Development Process
    public function storeDevelopmentProcess(Request $request)
    {
        $validated = $request->validate([
            'development_process_title.*' => 'required|string|max:255',
            'development_process_description.*' => 'required|string|max:255',
            'development_process_image.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        foreach ($request->development_process_title as $index => $title) {
            $process = new DevelopmentProcess();
            $process->title = $title;
            $process->description = $request->development_process_description[$index];

            if ($request->hasFile('development_process_image') && $request->file('development_process_image')[$index]) {
                $image = $request->file('development_process_image')[$index];
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/development-process'), $imageName);
                $process->image = $imageName;
            }

            $process->save();
        }

        return redirect()->back()->with('success', 'Development Process saved successfully!');
    }

    // Store Benefits
    public function storeBenefits(Request $request)
    {
        $validated = $request->validate([
            'benefits_title.*' => 'required|string|max:255',
            'benefits_description.*' => 'required|string|max:255',
            'benefits_image.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        foreach ($request->benefits_title as $index => $title) {
            $benefit = new Benefit();
            $benefit->title = $title;
            $benefit->description = $request->benefits_description[$index];

            if ($request->hasFile('benefits_image') && $request->file('benefits_image')[$index]) {
                $image = $request->file('benefits_image')[$index];
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/benefits'), $imageName);
                $benefit->image = $imageName;
            }

            $benefit->save();
        }

        return redirect()->back()->with('success', 'Benefits saved successfully!');
    }
}
