<?php
require('config.php');
require('fpdf/fpdf.php');

/* ✅ CHECK ID FIRST */
if(!isset($_GET['id']) || $_GET['id'] == ''){
    die("No ID received");
}

$id = intval($_GET['id']);

/* ✅ FETCH DATA */
$result = mysqli_query($conn, "SELECT * FROM outpass WHERE id = $id");

if(mysqli_num_rows($result) == 0){
    die("Invalid Outpass ID");
}

$row = mysqli_fetch_assoc($result);


/* PDF START */
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();


/* ===== CENTER CROSS LINES ===== */


function QuarterBox($pdf, $row, $x, $y, $title){

    $boxWidth  = 105;
    $boxHeight = 145;
    $margin = 8;

    /* Border */
    $pdf->SetLineWidth(0.5);
    $pdf->Rect($x+$margin, $y+$margin, 
               $boxWidth-($margin*1.3), 
               $boxHeight-($margin*0.6));

    /* Logo */
    $pdf->Image('images/school_logo.png', 
                $x+$margin+2, 
                $y+$margin+5, 
                80);
    



    /* Copy Title */
    $pdf->SetFont('Arial','B',10);
    $pdf->SetXY($x, $y+35);
    $pdf->Cell($boxWidth,6,$title,0,1,'C');


    /* Student Details */
    $pdf->SetXY($x + $margin + 5, $y + $margin + 23);
    $pdf->Cell(40,6,'ID : '.$row['id'],0,0,'L');


    $pdf->SetFont('Arial','',14);
    $pdf->SetXY($x+$margin+5, $y+45);




    $pdf->Cell(30,6,'Name:',0,0);
    $pdf->MultiCell(55,6,$row['student_name'],0,1);
    $pdf->Ln(4);
    
    $pdf->SetX($x+$margin+5);
    $pdf->Cell(30,6,'Class:',0,0);
    $pdf->Cell(55,6,$row['class_section'],0,1);
    $pdf->Ln(4);

    $pdf->SetX($x+$margin+5);
    $pdf->Cell(30,6,'Date:',0,0);
    $pdf->Cell(55,6,$row['date'],0,1);
    $pdf->Ln(4);

    $pdf->SetX($x+$margin+5);
    $pdf->Cell(30,6,'Time:',0,0);
    $pdf->Cell(55,6,$row['time'],0,1);
    $pdf->Ln(4);

    $pdf->SetX($x+$margin+5);
    $pdf->Cell(30,6,'Reason:',0,0);
    $pdf->MultiCell(55,6,$row['reason'],0,1);
    $pdf->Ln(4);

    $pdf->SetX($x+$margin+5);
    $pdf->Cell(30,6,'Along With:',0,0);
    $pdf->Cell(55,6,$row['with_whom'],0,1);
    $pdf->Ln(4);

    // If Guardian selected, show name
    if($row['with_whom'] == 'Guardian'){
        $pdf->SetX($x+$margin+5);
        $pdf->Cell(30,6,'Guardian:',0,0);
        $pdf->Cell(55,6,$row['guardian_name'],0,1);
        $pdf->Ln(3);
    }

    $pdf->SetX($x+$margin+5);
    $pdf->Cell(30,6,'Van No:',0,0);
    $pdf->Cell(55,6,$row['van_number'],0,1);
    $pdf->Ln(5);


    /* Signature Section */
    $pdf->SetY($y+$boxHeight-25);

    // Parent Sign (Left)
    $pdf->SetX($x+$margin+5);
    $pdf->Cell(40,6,'',0,0,'C');

    // Authorized Sign (Right)
    $pdf->SetX($x+$boxWidth-55);
    $pdf->Cell(40,6,'',0,1,'C');

    $pdf->Ln(10);
    $pdf->SetX($x+$margin+5);
    $pdf->Cell(30,6,'Principal Sign',0,0,'C');

    $pdf->Ln(0);
    $pdf->SetX($x+$boxWidth-55);
    $pdf->Cell(60,6,'Parent Sign',0,1,'C');
    
}

/* ===== 4 COPIES (OLD LAYOUT) ===== */

QuarterBox($pdf, $row, 0, 0, 'STUDENT OUTPASS');
QuarterBox($pdf, $row, 105, 0, 'STUDENT OUTPASS');


$pdf->Output();
?>
