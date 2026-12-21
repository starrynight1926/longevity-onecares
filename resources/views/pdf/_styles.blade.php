@page { size: A4 portrait; margin: 0; }
body { font-family: 'DejaVu Sans', sans-serif; color: #283746; background: #F7F5F0; margin: 0; padding: 0; }
.page { width: 182mm; height: 261mm; margin: 0; padding: 18mm 14mm; page-break-after: always; page-break-inside: avoid; position: relative; background: #F7F5F0; }
.page:last-child { page-break-after: auto; }
.chrome-top { position: absolute; top: 8mm; left: 14mm; width: 182mm; font-size: 9pt; color: #10293F; letter-spacing: 3px; font-weight: bold; }
.chrome-top .right { float: right; letter-spacing: 1px; font-weight: normal; color: #607381; }
.chrome-bot { position: absolute; bottom: 8mm; left: 14mm; width: 182mm; font-size: 7pt; color: #607381; letter-spacing: 1px; }
.chrome-bot .right { float: right; }

h1.title { font-family: 'DejaVu Serif', serif; font-weight: bold; color: #10293F; margin: 0; }
h2.section { font-family: 'DejaVu Serif', serif; font-weight: bold; color: #10293F; font-size: 20pt; margin: 0 0 6mm 0; }
h3.col-title { font-size: 10pt; color: #2DAAA3; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 3mm 0; font-weight: bold; }
.accent { color: #2DAAA3; }
.muted { color: #607381; }
.divider { border-bottom: 0.5pt solid #D6E0E4; margin: 2mm 0; }
.label { font-size: 7pt; color: #607381; text-transform: uppercase; letter-spacing: 1px; margin-top: 2mm; }
.value { font-size: 10pt; color: #283746; margin-bottom: 1mm; }

.cover-inner { position: absolute; top: 85mm; left: 14mm; width: 182mm; text-align: center; }
.cover-inner .title { font-size: 28pt; color: #10293F; line-height: 1.2; }
.cover-inner .subtitle { font-family: 'DejaVu Serif', serif; font-size: 22pt; color: #10293F; margin-top: 12mm; font-weight: bold; }
.cover-inner .code { font-size: 14pt; color: #2DAAA3; font-weight: bold; margin-top: 6mm; letter-spacing: 2px; }
.cover-inner .date { font-size: 10pt; color: #607381; margin-top: 2mm; }
.cover-ornament { position: absolute; left: 85mm; top: 70mm; width: 40mm; height: 0.8pt; background: #2DAAA3; }

table.cols { width: 100%; border-collapse: collapse; }
table.cols td { width: 50%; vertical-align: top; padding: 0 5mm; }
table.cols td:first-child { padding-left: 0; }
table.cols td:last-child { padding-right: 0; }

/* 2-col info layout with icon per row */
table.info-grid { width: 100%; border-collapse: collapse; margin-top: 2mm; }
table.info-grid td { vertical-align: top; padding: 2mm 3mm 2mm 0; border-bottom: 0.3pt solid #E3E8EC; }
table.info-grid td.ic { width: 8mm; padding-top: 3mm; }
table.info-grid td.lv { width: 36%; }
.info-label { font-size: 7pt; color: #607381; text-transform: uppercase; letter-spacing: 1px; }
.info-value { font-size: 10pt; color: #10293F; margin-top: 0.5mm; }

/* Section heading with icon */
.sec-head { margin: 0 0 5mm 0; }
.sec-head table { border-collapse: collapse; }
.sec-head td { vertical-align: middle; padding: 0 4mm 0 0; }
.sec-head .title-txt { font-family: 'DejaVu Serif', serif; font-weight: bold; color: #10293F; font-size: 20pt; }
.sec-head .desc { font-size: 9pt; color: #607381; margin-top: 1.5mm; }

/* BMI gauge */
.bmi-wrap { margin-top: 8mm; text-align: center; }
.bmi-number { font-family: 'DejaVu Serif', serif; font-weight: bold; font-size: 48pt; color: #10293F; line-height: 1; }
.bmi-unit { font-size: 10pt; color: #607381; letter-spacing: 1px; }
.bmi-label-big { margin-top: 4mm; font-size: 14pt; color: #2DAAA3; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; }
.bmi-bar { margin: 10mm auto 4mm; width: 150mm; height: 12mm; border-collapse: collapse; }
.bmi-bar td { height: 8mm; border: 0.5pt solid #fff; font-size: 7pt; color: #fff; text-align: center; vertical-align: middle; letter-spacing: 1px; }
.bmi-bar .b1 { background: #7DAFE0; }  /* Gầy */
.bmi-bar .b2 { background: #4CB996; }  /* Bình thường */
.bmi-bar .b3 { background: #E7B251; }  /* Thừa cân */
.bmi-bar .b4 { background: #D97A6C; }  /* Béo phì */
.bmi-range { width: 150mm; margin: 0 auto; }
.bmi-range td { font-size: 7pt; color: #607381; text-align: center; padding-top: 1mm; }
.bmi-info-row { width: 150mm; margin: 12mm auto 0; border-collapse: collapse; }
.bmi-info-row td { padding: 3mm 4mm; border-bottom: 0.3pt solid #D6E0E4; font-size: 10pt; }
.bmi-info-row td.lbl { width: 50%; color: #607381; font-size: 8pt; letter-spacing: 1px; text-transform: uppercase; }

/* Lab table */
table.lab { width: 100%; border-collapse: collapse; margin-top: 3mm; }
table.lab thead td { background: #10293F; color: #fff; font-size: 8pt; letter-spacing: 1px; text-transform: uppercase; padding: 2.5mm 3mm; font-weight: bold; }
table.lab tbody td { font-size: 9pt; padding: 2mm 3mm; border-bottom: 0.3pt solid #E3E8EC; vertical-align: top; }
table.lab tbody tr.empty td { color: #B0BCC5; }
.grade-badge { display: inline-block; min-width: 6mm; padding: 0.5mm 2mm; text-align: center; font-weight: bold; font-size: 9pt; color: #fff; border-radius: 2mm; }
.grade-A { background: #4CB996; }
.grade-B { background: #7DAFE0; }
.grade-C { background: #E7B251; }
.grade-D { background: #D97A6C; }
.grade-none { color: #B0BCC5; font-size: 9pt; }

.note-block { background: #FFFFFF; border: 0.5pt solid #D6E0E4; padding: 6mm 7mm; min-height: 110mm; font-size: 10pt; line-height: 1.6; color: #283746; }
.signature { margin-top: 20mm; font-size: 10pt; color: #283746; }
.signature .line { display: inline-block; width: 60mm; border-bottom: 0.5pt solid #10293F; }
.disclaimer { position: absolute; left: 14mm; width: 182mm; bottom: 20mm; font-size: 8pt; color: #607381; font-style: italic; text-align: center; }
