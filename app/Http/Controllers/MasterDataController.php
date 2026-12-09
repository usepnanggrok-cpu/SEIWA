<?php

/**
 * File: app/Http/Controllers/MasterDataController.php
 * Fungsi: Controller master data sistem
 * Deskripsi: Mengelola data referensi sistem meliputi master part V-Belt, lini produksi, jenis defect, dan lokasi gudang.
 */

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterLocation;
use App\Models\MasterPart;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->get('tab', 'parts');

        $parts = MasterPart::latest()->paginate(10, ['*'], 'parts_page');
        $lines = MasterLine::latest()->paginate(10, ['*'], 'lines_page');
        $defects = MasterDefect::latest()->paginate(10, ['*'], 'defects_page');
        $locations = MasterLocation::latest()->paginate(10, ['*'], 'locations_page');

        return view('master.index', compact('activeTab', 'parts', 'lines', 'defects', 'locations'));
    }

    // --- Master Part Store & Update & Delete ---
    public function storePart(Request $request)
    {
        $validated = $request->validate([
            'part_number' => 'required|string|max:100|unique:master_parts,part_number',
            'product_name' => 'required|string|max:255',
            'specification' => 'nullable|string',
            'customer' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $part = MasterPart::create($validated);
        ActivityLog::log('create_master_part', "Menambahkan Master Part: {$part->part_number}", 'MasterPart', $part->id);

        return redirect()->route('master.index', ['tab' => 'parts'])->with('success', "Master Part {$part->part_number} berhasil ditambahkan.");
    }

    public function updatePart(Request $request, $id)
    {
        $part = MasterPart::findOrFail($id);
        $validated = $request->validate([
            'part_number' => 'required|string|max:100|unique:master_parts,part_number,'.$part->id,
            'product_name' => 'required|string|max:255',
            'specification' => 'nullable|string',
            'customer' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $part->update($validated);
        ActivityLog::log('update_master_part', "Memperbarui Master Part: {$part->part_number}", 'MasterPart', $part->id);

        return redirect()->route('master.index', ['tab' => 'parts'])->with('success', "Master Part {$part->part_number} berhasil diperbarui.");
    }

    public function destroyPart($id)
    {
        $part = MasterPart::findOrFail($id);
        $num = $part->part_number;
        $part->delete();
        ActivityLog::log('delete_master_part', "Menghapus Master Part: {$num}", 'MasterPart', $id);

        return redirect()->route('master.index', ['tab' => 'parts'])->with('success', "Master Part {$num} berhasil dihapus.");
    }

    // --- Master Line Store & Update & Delete ---
    public function storeLine(Request $request)
    {
        $validated = $request->validate([
            'line_code' => 'required|string|max:50|unique:master_lines,line_code',
            'line_name' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $line = MasterLine::create($validated);
        ActivityLog::log('create_master_line', "Menambahkan Master Line: {$line->line_name}", 'MasterLine', $line->id);

        return redirect()->route('master.index', ['tab' => 'lines'])->with('success', "Master Line {$line->line_name} berhasil ditambahkan.");
    }

    public function updateLine(Request $request, $id)
    {
        $line = MasterLine::findOrFail($id);
        $validated = $request->validate([
            'line_code' => 'required|string|max:50|unique:master_lines,line_code,'.$line->id,
            'line_name' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $line->update($validated);
        ActivityLog::log('update_master_line', "Memperbarui Master Line: {$line->line_name}", 'MasterLine', $line->id);

        return redirect()->route('master.index', ['tab' => 'lines'])->with('success', "Master Line {$line->line_name} berhasil diperbarui.");
    }

    public function destroyLine($id)
    {
        $line = MasterLine::findOrFail($id);
        $name = $line->line_name;
        $line->delete();
        ActivityLog::log('delete_master_line', "Menghapus Master Line: {$name}", 'MasterLine', $id);

        return redirect()->route('master.index', ['tab' => 'lines'])->with('success', "Master Line {$name} berhasil dihapus.");
    }

    // --- Master Defect Store & Update & Delete ---
    public function storeDefect(Request $request)
    {
        $validated = $request->validate([
            'defect_code' => 'required|string|max:50|unique:master_defects,defect_code',
            'defect_name' => 'required|string|max:100',
            'category' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $defect = MasterDefect::create($validated);
        ActivityLog::log('create_master_defect', "Menambahkan Master Defect: {$defect->defect_name}", 'MasterDefect', $defect->id);

        return redirect()->route('master.index', ['tab' => 'defects'])->with('success', "Master Defect {$defect->defect_name} berhasil ditambahkan.");
    }

    public function updateDefect(Request $request, $id)
    {
        $defect = MasterDefect::findOrFail($id);
        $validated = $request->validate([
            'defect_code' => 'required|string|max:50|unique:master_defects,defect_code,'.$defect->id,
            'defect_name' => 'required|string|max:100',
            'category' => 'nullable|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $defect->update($validated);
        ActivityLog::log('update_master_defect', "Memperbarui Master Defect: {$defect->defect_name}", 'MasterDefect', $defect->id);

        return redirect()->route('master.index', ['tab' => 'defects'])->with('success', "Master Defect {$defect->defect_name} berhasil diperbarui.");
    }

    public function destroyDefect($id)
    {
        $defect = MasterDefect::findOrFail($id);
        $name = $defect->defect_name;
        $defect->delete();
        ActivityLog::log('delete_master_defect', "Menghapus Master Defect: {$name}", 'MasterDefect', $id);

        return redirect()->route('master.index', ['tab' => 'defects'])->with('success', "Master Defect {$name} berhasil dihapus.");
    }

    // --- Master Location Store & Update & Delete ---
    public function storeLocation(Request $request)
    {
        $validated = $request->validate([
            'location_code' => 'required|string|max:50|unique:master_locations,location_code',
            'location_name' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $location = MasterLocation::create($validated);
        ActivityLog::log('create_master_location', "Menambahkan Lokasi: {$location->location_name}", 'MasterLocation', $location->id);

        return redirect()->route('master.index', ['tab' => 'locations'])->with('success', "Master Lokasi {$location->location_name} berhasil ditambahkan.");
    }

    public function updateLocation(Request $request, $id)
    {
        $location = MasterLocation::findOrFail($id);
        $validated = $request->validate([
            'location_code' => 'required|string|max:50|unique:master_locations,location_code,'.$location->id,
            'location_name' => 'required|string|max:100',
            'status' => 'required|in:active,inactive',
        ]);

        $location->update($validated);
        ActivityLog::log('update_master_location', "Memperbarui Lokasi: {$location->location_name}", 'MasterLocation', $location->id);

        return redirect()->route('master.index', ['tab' => 'locations'])->with('success', "Master Lokasi {$location->location_name} berhasil diperbarui.");
    }

    public function destroyLocation($id)
    {
        $location = MasterLocation::findOrFail($id);
        $name = $location->location_name;
        $location->delete();
        ActivityLog::log('delete_master_location', "Menghapus Lokasi: {$name}", 'MasterLocation', $id);

        return redirect()->route('master.index', ['tab' => 'locations'])->with('success', "Master Lokasi {$name} berhasil dihapus.");
    }
}
