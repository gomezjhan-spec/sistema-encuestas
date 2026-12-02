<?php
declare(strict_types=1);
// PDF 1.4 de texto, fuente estándar Helvetica y paginación.
function make_pdf(array $lines): string {
 $pages=array_chunk($lines?:['Sin registros'],42);$n=count($pages);$objects=[1=>'<< /Type /Catalog /Pages 2 0 R >>',2=>'<< /Type /Pages /Count '.$n.' /Kids ['.implode(' ',array_map(fn($i)=>(4+$i*2).' 0 R',range(0,$n-1))).'] >>',3=>'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>'];
 foreach($pages as $i=>$page){$p=4+$i*2;$c=$p+1;$stream="BT /F1 11 Tf 45 790 Td 17 TL\n";foreach($page as $line){$line=iconv('UTF-8','Windows-1252//TRANSLIT',(string)$line);$line=str_replace(['\\','(',')',"\r","\n"],['\\\\','\\(','\\)',' ',' '],$line?:'');$stream.='('.$line.") Tj T*\n";}$stream.="ET\n";$objects[$p]='<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents '.$c.' 0 R >>';$objects[$c]='<< /Length '.strlen($stream)." >>\nstream\n".$stream.'endstream';}
 $pdf="%PDF-1.4\n";$offset=[0];foreach($objects as $id=>$obj){$offset[$id]=strlen($pdf);$pdf.="$id 0 obj\n$obj\nendobj\n";}$start=strlen($pdf);$pdf.="xref\n0 ".count($offset)."\n0000000000 65535 f \n";foreach(array_slice($offset,1) as $o)$pdf.=sprintf('%010d 00000 n ',$o)."\n";return $pdf.'trailer << /Size '.count($offset)." /Root 1 0 R >>\nstartxref\n$start\n%%EOF\n";
}
