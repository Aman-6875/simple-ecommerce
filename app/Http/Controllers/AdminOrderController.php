<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function invoice(Order $order)
    {
        $settings = \App\Models\Setting::first();
        return view('admin.orders.invoice', compact('order', 'settings'));
    }

    public function downloadInvoice(Order $order)
    {
        $settings = \App\Models\Setting::first();
        // Render the PDF-optimized view to HTML
        $html = view('admin.orders.invoice-pdf', compact('order', 'settings'))->render();

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 15,
            'margin_bottom' => 15,
            'default_font' => 'dejavusans',
            'tempDir' => storage_path('app/mpdf'),
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'autoVietnamese' => true,
            'autoArabic' => true,
        ]);

        $mpdf->WriteHTML('<style>body { font-family: dejavusans; }</style>' . $html);

        $filename = 'invoice-' . $order->id . '.pdf';

        return response()->streamDownload(function () use ($mpdf) {
            echo $mpdf->Output('', \Mpdf\Output\Destination::STRING_RETURN);
        }, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
