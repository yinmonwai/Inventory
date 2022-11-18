<?php

namespace App\Traits;

trait WithPrinting
{
    // public function printToPDF($view, $data, $date, $name, $orientation = 'L')
    // {
    //     $printOutTime = now()->format('Y_m_d_Hi');
    //     $pdf = \PDF::loadView($view, compact('data', 'date'), [], [
    //         'orientation' => $orientation,
    //         'use_kwt' => true
    //     ]);
    //     return response()->streamDownload(
    //         fn () => $pdf->stream(),
    //         "{$printOutTime}_$name.pdf"
    //     );
    // }

    public function printToPDF($view, $data, $date, $name, $orientation = 'L', $format = 'A4')
    {
        $printOutTime = now()->format('Y_m_d_Hi');
        $pdf = \PDF::loadView($view, compact('data', 'date'), [], [
            'format' => $format,
            'orientation' => $orientation,
            'use_kwt' => true
        ]);

        $name = "{$printOutTime}_$name.pdf";
        $pdf->save(storage_path("app/$name"));

        return route('download', $name);
    }

    public function getPrintSize()
    {
        if (app('Store')->is_slip_printer) {
            return [80, 100];
        } else {
            return 'A5';
        }
    }
}
