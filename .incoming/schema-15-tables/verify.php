<?php
/**
 * verify.php — standalone end-to-end check for the OneCare schema + seed design,
 * independent of Laravel. Builds the schema in SQLite, re-implements the seeders
 * in plain PDO using the same data, then prints the checklist from SPEC.md §9.
 *
 * Usage: php verify.php
 */

$dbfile = __DIR__ . '/verify.db';
if (file_exists($dbfile)) unlink($dbfile);

$pdo = new PDO('sqlite:' . $dbfile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON;');

// --- 1) schema ---
$ddl = file_get_contents(__DIR__ . '/schema.sql');
// sqlite3 PHP driver executes multiple statements via exec() fine
$pdo->exec($ddl);

$now = date('Y-m-d H:i:s');

function upsert(PDO $pdo, string $table, array $keys, array $cols): void
{
    $all = array_merge($keys, $cols);
    $columns = implode(',', array_map(fn($c) => '"' . $c . '"', array_keys($all)));
    $placeholders = implode(',', array_fill(0, count($all), '?'));
    $updateSet = implode(',', array_map(fn($c) => '"' . $c . '"=excluded."' . $c . '"', array_keys($cols)));
    $conflict = implode(',', array_map(fn($c) => '"' . $c . '"', array_keys($keys)));
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders) " .
           "ON CONFLICT($conflict) DO UPDATE SET $updateSet";
    $pdo->prepare($sql)->execute(array_values($all));
}

function slugUpper(string $s): string
{
    $map = [
        'á'=>'a','à'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a','ă'=>'a','ắ'=>'a','ằ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a',
        'â'=>'a','ấ'=>'a','ầ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a',
        'é'=>'e','è'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e','ê'=>'e','ế'=>'e','ề'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
        'í'=>'i','ì'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
        'ó'=>'o','ò'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o','ô'=>'o','ố'=>'o','ồ'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o',
        'ơ'=>'o','ớ'=>'o','ờ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
        'ú'=>'u','ù'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u','ư'=>'u','ứ'=>'u','ừ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
        'ý'=>'y','ỳ'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y',
        'đ'=>'d',
    ];
    $s = mb_strtolower($s);
    $s = strtr($s, $map);
    $s = preg_replace('/[^a-z0-9]+/', '_', $s);
    $s = trim($s, '_');
    return strtoupper($s);
}

// --- 2) GeneCatalog (59) ---
$groups = [
    'A' => ['Tăng huyết áp nguyên phát','Rối loạn lipid máu','Xơ vữa động mạch','Bệnh mạch vành','Rung nhĩ','Đột quỵ thiếu máu cục bộ','Đột quỵ xuất huyết','Phình động mạch chủ','Suy tim','Tăng homocysteine','Huyết khối tĩnh mạch sâu','Thiếu máu cơ tim'],
    'B' => ['Đái tháo đường type 2','Kháng insulin','Béo phì','Gout - tăng acid uric','Gan nhiễm mỡ không do rượu','Viêm gan virus B','Xơ gan','Sỏi thận','Suy thận mạn','Chuyển hóa rượu kém','Hội chứng chuyển hóa'],
    'C' => ['Thoái hóa khớp gối','Thoát vị đĩa đệm','Loãng xương','Viêm khớp dạng thấp','Đau lưng mạn','Chấn thương dây chằng'],
    'D' => ['Đau nửa đầu Migraine','Suy giảm trí nhớ sớm','Alzheimer khởi phát muộn','Parkinson','Động kinh','Bệnh thần kinh ngoại biên','Rối loạn tiền đình','Rối loạn lo âu'],
    'E' => ['Cận thị tiến triển','Thoái hóa điểm vàng','Đục thủy tinh thể','Tăng nhãn áp - Glaucoma','Khô mắt','Võng mạc đái tháo đường','Mù màu'],
    'F' => ['Lupus ban đỏ','Viêm khớp vẩy nến','Suy giảm miễn dịch','Dị ứng mạn'],
    'G' => ['Hen phế quản','Bệnh phổi tắc nghẽn mạn tính'],
    'H' => ['Mất ngủ','Trầm cảm','Rối loạn giấc ngủ REM','Ngưng thở khi ngủ'],
    'I' => ['Viêm loét dạ dày','Trào ngược dạ dày thực quản','Hội chứng ruột kích thích'],
    'J' => ['Viêm mũi dị ứng','Suy giảm thính lực'],
];
$order = 0;
foreach ($groups as $cat => $names) {
    foreach ($names as $name) {
        $order++;
        upsert($pdo, 'gene_catalog',
            ['code' => $cat . '_' . slugUpper($name)],
            ['name_vi' => $name, 'category' => $cat, 'order_no' => $order,
             'created_at' => $now, 'updated_at' => $now]
        );
    }
}

// --- 3) CancerCatalog (20) ---
$cancers = [
    'Ung thư vú','Ung thư cổ tử cung','Ung thư buồng trứng','Ung thư nội mạc tử cung',
    'Ung thư đại trực tràng','Ung thư dạ dày','Ung thư gan','Ung thư tuyến tụy',
    'Ung thư phổi','Ung thư tuyến giáp','Ung thư thực quản','Ung thư thận',
    'Ung thư bàng quang','Ung thư da - Melanoma','U lympho không Hodgkin','Bệnh bạch cầu',
    'Ung thư não','Ung thư xương','Ung thư vòm họng','Đa u tủy xương',
];
foreach ($cancers as $i => $name) {
    upsert($pdo, 'cancer_catalog',
        ['code' => 'CA_' . slugUpper($name)],
        ['name_vi' => $name, 'order_no' => $i + 1, 'created_at' => $now, 'updated_at' => $now]
    );
}

// --- 4) LabCatalog (32) ---
$labs = [
    ['WBC','Bạch cầu','10^9/L',4.0,10.0,'huyet_hoc'],
    ['RBC','Hồng cầu','10^12/L',3.9,5.2,'huyet_hoc'],
    ['HGB','Hemoglobin','g/L',120,160,'huyet_hoc'],
    ['MCV','Thể tích TB hồng cầu','fL',80,100,'huyet_hoc'],
    ['RDW','Dải phân bố HC','%',11.5,14.5,'huyet_hoc'],
    ['PLT','Tiểu cầu','10^9/L',150,400,'huyet_hoc'],
    ['GLU','Đường huyết đói','mmol/L',3.9,5.6,'chuyen_hoa'],
    ['HBA1C','HbA1c','%',null,5.7,'chuyen_hoa'],
    ['CHOL','Cholesterol toàn phần','mmol/L',null,5.2,'chuyen_hoa'],
    ['LDL_C','LDL-cholesterol','mmol/L',null,3.4,'chuyen_hoa'],
    ['HDL_C','HDL-cholesterol','mmol/L',1.0,null,'chuyen_hoa'],
    ['TG','Triglyceride','mmol/L',null,1.7,'chuyen_hoa'],
    ['AST','AST','U/L',null,35,'gan'],
    ['ALT','ALT','U/L',null,35,'gan'],
    ['GGT','GGT','U/L',null,38,'gan'],
    ['ALP','Phosphatase kiềm','U/L',35,105,'gan'],
    ['ALB','Albumin','g/L',35,50,'gan'],
    ['HBSAG','HBsAg','-',null,null,'gan'],
    ['CREA','Creatinine','µmol/L',53,97,'than'],
    ['EGFR','eGFR','mL/ph/1.73m2',90,null,'than'],
    ['UA','Acid uric','µmol/L',150,360,'than'],
    ['CA','Calci máu','mmol/L',2.15,2.55,'chuyen_hoa'],
    ['TSH','TSH','mIU/L',0.4,4.0,'noi_tiet'],
    ['FT4','FT4','ng/dL',0.9,1.7,'noi_tiet'],
    ['HS_CRP','hs-CRP','mg/L',null,3.0,'viem'],
    ['HCY','Homocysteine','µmol/L',null,15,'tim'],
    ['SPO2','SpO2','%',95,null,'kham'],
    ['BP','Huyết áp','mmHg',null,null,'kham'],
    ['BMI','BMI','kg/m2',18.5,24.9,'kham'],
    ['CA125','CA 125','U/mL',null,35,'ung_thu'],
    ['CA153','CA 15-3','U/mL',null,30,'ung_thu'],
    ['CEA','CEA','ng/mL',null,5,'ung_thu'],
];
foreach ($labs as $l) {
    upsert($pdo, 'lab_catalog',
        ['code' => $l[0]],
        ['name' => $l[1], 'unit' => $l[2], 'ref_low' => $l[3], 'ref_high' => $l[4],
         'group' => $l[5], 'created_at' => $now, 'updated_at' => $now]
    );
}

// --- 5) SectionCatalog (16) ---
$sections = [
    ['OVERALL_SCORE','Điểm sức khỏe tổng quát','Overall Health Score','score'],
    ['BIO_AGE','Tuổi sinh học','Biological Age','age'],
    ['CV_STROKE','Tim mạch & đột quỵ','Cardiovascular & Stroke','heart'],
    ['METABOLIC','Chuyển hóa & đái tháo đường','Metabolic & Diabetes','metabolic'],
    ['LIVER_KIDNEY','Gan & thận','Liver & Kidney','organ'],
    ['MUSCULOSKELETAL','Cơ xương khớp','Musculoskeletal','bone'],
    ['NEURO_COGNITIVE','Thần kinh & nhận thức','Neuro-cognitive','brain'],
    ['EYE','Mắt & thị lực','Eye & Vision','eye'],
    ['IMMUNE_INFLAM','Miễn dịch & viêm','Immune & Inflammation','shield'],
    ['RESPIRATORY','Hô hấp','Respiratory','lung'],
    ['MENTAL_SLEEP','Tinh thần & giấc ngủ','Mental & Sleep','moon'],
    ['DIGESTIVE','Tiêu hóa & dinh dưỡng','Digestive & Nutrition','leaf'],
    ['CANCER_RISK','Nguy cơ ung thư','Cancer Risk','ribbon'],
    ['LIFESTYLE','Lối sống','Lifestyle','activity'],
    ['PRIORITIES','Ưu tiên hành động','Action Priorities','target'],
    ['MONITORING_PLAN','Kế hoạch theo dõi','Monitoring Plan','calendar'],
];
foreach ($sections as $i => $s) {
    upsert($pdo, 'section_catalog',
        ['code' => $s[0]],
        ['name_vi' => $s[1], 'name_en' => $s[2], 'order_no' => $i + 1,
         'icon_slug' => $s[3], 'created_at' => $now, 'updated_at' => $now]
    );
}

// --- 6) Sample patient + report ---
$pdo->prepare("INSERT INTO patients (full_name, gender, dob, address, created_at, updated_at)
               VALUES (?,?,?,?,?,?)")
    ->execute(['Trần Minh Anh', 'Nữ', '1988-06-15', 'Hà Nội', $now, $now]);
$pid = (int)$pdo->lastInsertId();

foreach ([
    ['Tăng huyết áp','Có','Bố, mẹ'],
    ['Đái tháo đường type 2','Có','Mẹ'],
    ['Đột quỵ','Có','Ông nội'],
    ['Ung thư','Không',null],
    ['Bệnh tim mạch','Không rõ',null],
] as $f) {
    $pdo->prepare("INSERT INTO family_history_items (patient_id, condition, status, detail, created_at, updated_at) VALUES (?,?,?,?,?,?)")
        ->execute([$pid, $f[0], $f[1], $f[2], $now, $now]);
}

upsert($pdo, 'reports',
    ['record_code' => 'OC365-GEN-0001'],
    ['patient_id' => $pid, 'report_date' => '2026-12-18',
     'overall_score' => 77, 'overall_grade' => 'B',
     'biological_age' => 36.4, 'chronological_age' => 38.5,
     'sleep_hours' => 6.5, 'steps_per_day' => 6500, 'aerobic_minutes_week' => 90,
     'diet_note' => 'Ăn mặn, ít rau xanh.', 'alcohol_note' => '2-3 lần/tuần.',
     'smoking_status' => 'Không hút thuốc',
     'symptoms_text' => 'Đau nửa đầu, mất ngủ, mỏi lưng.',
     'status' => 'published', 'created_at' => $now, 'updated_at' => $now]
);
$rid = (int)$pdo->query("SELECT id FROM reports WHERE record_code='OC365-GEN-0001'")->fetchColumn();

// Gene results
$highCodes = ['A_TANG_HOMOCYSTEINE','C_THOAT_VI_DIA_DEM','B_CHUYEN_HOA_RUOU_KEM','D_DAU_NUA_DAU_MIGRAINE','H_MAT_NGU','J_VIEM_MUI_DI_UNG'];
$genes = $pdo->query("SELECT id, code FROM gene_catalog ORDER BY order_no")->fetchAll(PDO::FETCH_OBJ);
foreach ($genes as $i => $g) {
    $level = in_array($g->code, $highCodes, true) ? 'Cao'
           : ['Trung_binh','Trung_binh_dan_so','Thap'][$i % 3];
    $pdo->prepare("INSERT INTO report_gene_results (report_id, gene_id, risk_level, created_at, updated_at) VALUES (?,?,?,?,?)")
        ->execute([$rid, $g->id, $level, $now, $now]);
}

// Cancer results
$cancerRows = $pdo->query("SELECT id, code FROM cancer_catalog ORDER BY order_no")->fetchAll(PDO::FETCH_OBJ);
foreach ($cancerRows as $i => $c) {
    $level = ['Trung_binh','Trung_binh_dan_so','Thap','Trung_binh_dan_so'][$i % 4];
    if ($c->code === 'CA_UNG_THU_VU') $level = 'Trung_binh';
    $pdo->prepare("INSERT INTO report_cancer_results (report_id, cancer_id, risk_level, created_at, updated_at) VALUES (?,?,?,?,?)")
        ->execute([$rid, $c->id, $level, $now, $now]);
}

// Lab results
$labValues = [
    'ALB'=>[43,null],'CREA'=>[80,null],'GLU'=>[5.2,null],'HS_CRP'=>[1.8,null],
    'MCV'=>[89,null],'RDW'=>[13,null],'ALP'=>[72,null],'WBC'=>[5.8,null],
    'HBA1C'=>[5.8,null],'LDL_C'=>[3.2,null],'TG'=>[1.9,null],'AST'=>[22,null],
    'ALT'=>[30,null],'GGT'=>[34,null],'HBSAG'=>[null,'Âm tính'],'EGFR'=>[87,null],
    'UA'=>[350,null],'CA'=>[2.32,null],'TSH'=>[2.2,null],'FT4'=>[1.25,null],
    'SPO2'=>[98,null],'HCY'=>[14.8,null],
];
foreach ($labValues as $code => $v) {
    $labId = $pdo->prepare("SELECT id FROM lab_catalog WHERE code=?");
    $labId->execute([$code]);
    $lid = $labId->fetchColumn();
    if (!$lid) continue;
    $pdo->prepare("INSERT INTO report_lab_results (report_id, lab_id, value_num, value_text, created_at, updated_at) VALUES (?,?,?,?,?,?)")
        ->execute([$rid, $lid, $v[0], $v[1], $now, $now]);
}

// Sections (16)
$sectionScores = [
    'OVERALL_SCORE'=>[77,'B','Tổng quát ổn định'],
    'BIO_AGE'=>[null,null,'Tuổi sinh học trẻ hơn tuổi thật'],
    'CV_STROKE'=>[72,'B','Nguy cơ trung bình'],
    'METABOLIC'=>[70,'B','HbA1c cận cao'],
    'LIVER_KIDNEY'=>[82,'A','Tốt'],
    'MUSCULOSKELETAL'=>[68,'C','Thoát vị đĩa đệm'],
    'NEURO_COGNITIVE'=>[75,'B','Đau nửa đầu'],
    'EYE'=>[85,'A','Ổn định'],
    'IMMUNE_INFLAM'=>[78,'B','hs-CRP cận cao'],
    'RESPIRATORY'=>[88,'A','Tốt'],
    'MENTAL_SLEEP'=>[65,'C','Mất ngủ'],
    'DIGESTIVE'=>[80,'B','Tốt'],
    'CANCER_RISK'=>[83,'A','Thấp - TB'],
    'LIFESTYLE'=>[70,'B','Cần tăng vận động'],
    'PRIORITIES'=>[null,null,'5 ưu tiên'],
    'MONITORING_PLAN'=>[null,null,'NOW..M12'],
];
foreach ($sectionScores as $code => [$score, $grade, $status]) {
    $sid = $pdo->prepare("SELECT id FROM section_catalog WHERE code=?");
    $sid->execute([$code]);
    $secId = $sid->fetchColumn();
    $pdo->prepare("INSERT INTO report_sections (report_id, section_id, score, grade, status_text, interpretation_md, next_action_md, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?)")
        ->execute([$rid, $secId, $score, $grade, $status, '- Diễn giải', '- Hành động', $now, $now]);
}

// Priorities (5)
foreach ([
    [1,'Kiểm soát homocysteine','Bổ sung B6/B9/B12','Cao','heart'],
    [2,'Giảm HbA1c <5.7%','Giảm tinh bột tinh chế','Cao','metabolic'],
    [3,'Phục hồi cột sống','Vật lý trị liệu','Vua','bone'],
    [4,'Giấc ngủ & migraine','Vệ sinh giấc ngủ','Vua','brain'],
    [5,'Tầm soát ung thư vú','Siêu âm hằng năm','Duy_tri','ribbon'],
] as $p) {
    $pdo->prepare("INSERT INTO report_priorities (report_id, rank, title, description, priority_level, icon_slug, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([$rid, $p[0], $p[1], $p[2], $p[3], $p[4], $now, $now]);
}

// Milestones (6)
foreach ([
    ['NOW','Ngay bây giờ'],['M1','Sau 1 tháng'],['M3','Sau 3 tháng'],
    ['M6','Sau 6 tháng'],['M9','Sau 9 tháng'],['M12','Sau 12 tháng'],
] as $i => $m) {
    $pdo->prepare("INSERT INTO monitoring_milestones (report_id, milestone_code, label_vi, action_md, deliverables_md, order_no, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([$rid, $m[0], $m[1], '- Hành động', '- Đầu ra', $i+1, $now, $now]);
}

// Doctor notes
$pdo->prepare("INSERT INTO doctor_notes (report_id, doctor_name, consulted_at, summary_md, disclaimer_md, created_at, updated_at) VALUES (?,?,?,?,?,?,?)")
    ->execute([$rid, 'BS. Nguyễn Hoàng', '2026-12-18',
        "- Tổng quát mức B\n- Trọng tâm 12 tháng: homocysteine, HbA1c, cột sống",
        'Chỉ mang tính tham khảo.', $now, $now]);

// --- 7) Checklist ---
function count_rows(PDO $pdo, string $t, string $where = ''): int
{
    $sql = "SELECT COUNT(*) FROM $t" . ($where ? " WHERE $where" : '');
    return (int)$pdo->query($sql)->fetchColumn();
}

$checks = [
    'gene_catalog = 59'           => [count_rows($pdo,'gene_catalog'), 59],
    'cancer_catalog = 20'         => [count_rows($pdo,'cancer_catalog'), 20],
    'section_catalog = 16'        => [count_rows($pdo,'section_catalog'), 16],
    'lab_catalog = 32'            => [count_rows($pdo,'lab_catalog'), 32],
    "reports.record_code=OC365-GEN-0001 exists" => [count_rows($pdo,'reports',"record_code='OC365-GEN-0001'"), 1],
    'report_gene_results = 59'    => [count_rows($pdo,'report_gene_results'), 59],
    'report_cancer_results = 20'  => [count_rows($pdo,'report_cancer_results'), 20],
    'report_sections = 16'        => [count_rows($pdo,'report_sections'), 16],
    'report_priorities = 5'       => [count_rows($pdo,'report_priorities'), 5],
    'monitoring_milestones = 6'   => [count_rows($pdo,'monitoring_milestones'), 6],
];

// HbA1c join query
$hba1c = $pdo->query("SELECT r.value_num FROM report_lab_results r JOIN lab_catalog l ON l.id=r.lab_id WHERE l.code='HBA1C'")->fetchColumn();
$checks['HbA1c lab value = 5.8'] = [(float)$hba1c, 5.8];

// Count of high-risk genes
$hi = count_rows($pdo,'report_gene_results',"risk_level='Cao'");
$checks['Gene risk_level=Cao = 6'] = [$hi, 6];

$ok = true;
foreach ($checks as $label => [$got, $want]) {
    $mark = ($got == $want) ? 'OK  ' : 'FAIL';
    if ($got != $want) $ok = false;
    echo "[$mark] $label  (got $got, want $want)\n";
}

// Idempotency: re-run catalog seeders should not duplicate
// Re-run the gene loop once more
$order = 0;
foreach ($groups as $cat => $names) {
    foreach ($names as $name) {
        $order++;
        upsert($pdo, 'gene_catalog',
            ['code' => $cat . '_' . slugUpper($name)],
            ['name_vi' => $name, 'category' => $cat, 'order_no' => $order,
             'created_at' => $now, 'updated_at' => $now]
        );
    }
}
$after = count_rows($pdo,'gene_catalog');
$mark = $after === 59 ? 'OK  ' : 'FAIL';
if ($after !== 59) $ok = false;
echo "[$mark] gene_catalog still = 59 after re-seed (got $after)\n";

echo "\n" . ($ok ? "ALL CHECKS PASSED" : "SOME CHECKS FAILED") . "\n";
exit($ok ? 0 : 1);
