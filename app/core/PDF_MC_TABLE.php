<?php

class PDF_MC_TABLE extends FPDF{
    var $widths;
    var $aligns;
    var $styles;

    function SetStyles($styles) {
        $this->styles = $styles;
    }

    function SetWidths($w)
    {
        //Set the array of column widths
        $this->widths=$w;
    }

    function SetAligns($a)
    {
        //Set the array of column alignments
        $this->aligns=$a;
    }

    // Page header
    function Header()
    {
        // Arial bold 15
        //$this->SetFillColor(217,217,217);
        $this->SetFillColor(255,255,255);
        $this->SetFont('Times','B',10);
        $this->SetTextColor(0);
        // Move to the right
        //$this->Cell(1);
        // Title
        //$this->Cell(178,5,'Universitas Kristen Krida Wacana',0,0,'L',1);
        //$this->Cell(22,5,'FR-12-04 / R1',0,0,'L',1);
        $this->Cell(178,5,'',0,0,'L',1);
        $this->Cell(22,5,'',0,0,'L',1);
        // Line break
        $this->Ln(10);
    }

    function Footer()
    {
        // Go to 1.5 cm from bottom
        $this->SetY(-15);
        // Select Arial italic 8
        $this->SetTextColor(0);
        $this->SetFont('Arial','',9);
        
        // Print centered page number
        // $this->AliasNbPages();
        // $this->Cell(0,10,'hal '.$this->PageNo().' dari {nb}',0,0,'R');

    }

    function Row($data, $minH,$b,$k)
    {
        $k = 195;
        // minH is the minimum height of the rectangle
        
        //Calculate the height of the row
        $nb=0;
        for($i=0;$i<count($data);$i++)
            $nb=max($nb, $this->NbLines($this->widths[$i], $data[$i]));
        $h=4*$nb;   																		// 4 is line height
        //Issue a page break first if needed
        $this->CheckPageBreak($h);
        //set X after page break
        $this->setX($this->GetX()-$k);
        //Draw the cells of the row
        for($i=0;$i<count($data);$i++)
        {
            $w=$this->widths[$i];
            $a=isset($this->aligns[$i]) ? $this->aligns[$i] : 'J';
            //Save the current position
            $x=$this->GetX();
            $y=$this->GetY();
            //Draw the border
            if ($h<$minH) $h=$minH;
            if ($b==1) $b='DF'; else $b='F';
            $this->Rect($x, $y, $w, $h, $b);								// draw border and fill
            //Setstyle font
            $this->SetFont('', isset($this->styles[$i]) ? $this->styles[$i] :'');
            //Print the text
            $this->MultiCell($w, 4, $data[$i], 1, $a );  					// 4 is line height
            //Put the position to the right of the cell
            $this->SetXY($x+$w, $y);
        }
        //Go to the next line
        $this->Ln($h);
    }

    function CheckPageBreak($h)
    {
        //If the height h would cause an overflow, add a new page immediately
        if($this->GetY()+$h>$this->PageBreakTrigger)
            $this->AddPage($this->CurOrientation);
    }

    function NbLines($w, $txt)
    {
        //Computes the number of lines a MultiCell of width w will take
        $cw=&$this->CurrentFont['cw'];
        if($w==0)
            $w=$this->w-$this->rMargin-$this->x;
        $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
        $s=str_replace("\r", '', $txt);
        $nb=strlen($s);
        if($nb>0 and $s[$nb-1]=="\n")
            $nb--;
        $sep=-1;
        $i=0;
        $j=0;
        $l=0;
        $nl=1;
        while($i<$nb)
        {
            $c=$s[$i];
            if($c=="\n")
            {
                $i++;
                $sep=-1;
                $j=$i;
                $l=0;
                $nl++;
                continue;
            }
            if($c==' ')
                $sep=$i;
            $l+=$cw[$c];
            if($l>$wmax)
            {
                if($sep==-1)
                {
                    if($i==$j)
                        $i++;
                }
                else
                    $i=$sep+1;
                $sep=-1;
                $j=$i;
                $l=0;
                $nl++;
            }
            else
                $i++;
        }
        return $nl;
    }
}
