@page { size: A4 portrait; margin: 0; }
* { box-sizing: border-box; }
body { font-family: 'DejaVu Sans', sans-serif; color: #283746; background: #F7F5F0; margin: 0; }
.page { width: 210mm; height: 297mm; padding: 18mm 14mm; margin: 0; page-break-after: always; page-break-inside: avoid; position: relative; background: #F7F5F0; overflow: hidden; }
.page:last-child { page-break-after: auto; }
.chrome-top { position: absolute; top: 8mm; left: 14mm; right: 14mm; font-size: 9pt; color: #10293F; letter-spacing: 3px; font-weight: bold; }
.chrome-top .right { float: right; letter-spacing: 1px; font-weight: normal; color: #607381; }
.chrome-bot { position: absolute; bottom: 8mm; left: 14mm; right: 14mm; font-size: 7pt; color: #607381; letter-spacing: 1px; }
.chrome-bot .right { float: right; }
h1.title { font-family: 'DejaVu Serif', serif; font-weight: bold; color: #10293F; margin: 0; }
h2.section { font-family: 'DejaVu Serif', serif; font-weight: bold; color: #10293F; font-size: 20pt; margin: 0 0 6mm 0; }
h3.col-title { font-size: 10pt; color: #2DAAA3; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 3mm 0; font-weight: bold; }
.accent { color: #2DAAA3; }
.muted { color: #607381; }
.divider { border-bottom: 0.5pt solid #D6E0E4; margin: 2mm 0; }
.label { font-size: 7pt; color: #607381; text-transform: uppercase; letter-spacing: 1px; margin-top: 2mm; }
.value { font-size: 10pt; color: #283746; margin-bottom: 1mm; }

.cover-inner { position: absolute; top: 85mm; left: 14mm; right: 14mm; text-align: center; }
.cover-inner .title { font-size: 28pt; color: #10293F; line-height: 1.2; }
.cover-inner .subtitle { font-family: 'DejaVu Serif', serif; font-size: 22pt; color: #10293F; margin-top: 12mm; font-weight: bold; }
.cover-inner .code { font-size: 14pt; color: #2DAAA3; font-weight: bold; margin-top: 6mm; letter-spacing: 2px; }
.cover-inner .date { font-size: 10pt; color: #607381; margin-top: 2mm; }
.cover-ornament { position: absolute; left: 50%; top: 70mm; width: 40mm; height: 0.8pt; background: #2DAAA3; margin-left: -20mm; }

table.cols { width: 100%; border-collapse: collapse; }
table.cols td { width: 33.33%; vertical-align: top; padding: 0 4mm; }
table.cols td:first-child { padding-left: 0; }
table.cols td:last-child { padding-right: 0; }

.note-block { background: #FFFFFF; border: 0.5pt solid #D6E0E4; padding: 6mm 7mm; min-height: 110mm; font-size: 10pt; line-height: 1.6; color: #283746; }
.signature { margin-top: 20mm; font-size: 10pt; color: #283746; }
.signature .line { display: inline-block; width: 60mm; border-bottom: 0.5pt solid #10293F; }
.disclaimer { position: absolute; left: 14mm; right: 14mm; bottom: 20mm; font-size: 8pt; color: #607381; font-style: italic; text-align: center; }
