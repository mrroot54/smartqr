<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// ✅ UPDATED IMPORTS for BaconQrCode v3+
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\GdImageBackend; // ✅ NOTE: Small 'd' in 'Gd'
use BaconQrCode\Renderer\Style\RendererStyle;
use BaconQrCode\Writer;

class TableController extends Controller
{
    // 1. Tables List Dikhane ke liye
    public function index()
    {
        $tables = Table::all();
        return view('admin.tables.index', compact('tables'));
    }

    // 2. Naya Table Banane ka Form
    public function create()
    {
        return view('admin.tables.create');
    }

    // 3. Data Save Karne ke liye + QR GENERATE
public function store(Request $request)
{
    // Validation
    $request->validate([
        'table_number' => 'required|integer|unique:tables,table_number',
    ]);

    // 1. Table Create karo
    $table = Table::create([
        'table_number' => $request->table_number,
        'status'       => 'available',
    ]);

    // 2. QR Code URL tayyar karo
    $url = route('table.scan', $table->qr_code);

    // 3. QR Image Generate karo using External API (No Local Library Error)
    // qrserver.com free API use kar rahe hain
    $apiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=" . urlencode($url);

    // Image content download karo
    $imageContent = file_get_contents($apiUrl);

    // 4. Image Storage mein save karo
    $fileName = 'table_qr_' . $table->qr_code . '.png';
    Storage::disk('public')->put('qrcodes/' . $fileName, $imageContent);

    // 5. Database mein image path update karo
    $table->qr_image_path = 'qrcodes/' . $fileName;
    $table->save();

    return redirect()->route('admin.tables.index')->with('success', 'Table created with QR Code!');
}

    // 4. Table Delete karne ke liye
    public function destroy($id)
    {
        $table = Table::findOrFail($id);
        if ($table->qr_image_path) {
            Storage::disk('public')->delete($table->qr_image_path);
        }
        $table->delete();
        return redirect()->back()->with('success', 'Table deleted.');
    }
}