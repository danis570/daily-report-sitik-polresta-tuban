<?php

namespace Danish\SiTikAttendanceGenerator\Service;

use Dompdf\Dompdf;
use Dompdf\Options;

class PdfService
{
    public function generate(
        string $html,
        string $filename = 'document.pdf'
    ): void {
        $options = new Options();

        $options->set('isRemoteEnabled', false);
        $options->set('chroot', dirname(__DIR__, 2));

        $dompdf = new Dompdf($options);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream($filename, [
            'Attachment' => false
        ]);
    }
}
