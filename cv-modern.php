<?php
declare(strict_types=1);

$data = json_decode((string) @file_get_contents(__DIR__ . '/storage/portfolio.json'), true) ?: [];
$name = (string) ($data['name'] ?? 'Java Dewangga');
$role = (string) ($data['role'] ?? 'Software Quality Assurance');
$email = (string) ($data['email'] ?? 'pengetesants@gmail.com');
$linkedin = (string) ($data['linkedin'] ?? '');
$instagram = (string) ($data['instagram'] ?? '');

function cleanPdfText(string $value): string {
  $value = preg_replace('/[^\x20-\x7E]/', '', $value) ?? '';
  return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
}
function text(float $x, float $y, int $size, string $value, string $font = 'F1', string $color = '0.08 0.16 0.27'): string {
  return "$color rg BT /$font $size Tf 1 0 0 1 $x $y Tm (" . cleanPdfText($value) . ") Tj ET\n";
}
function textWidth(string $value, int $size): float {
  static $w = null;
  if ($w === null) {
    $w = [' ' => 278, '.' => 278, ',' => 278, '-' => 333, '/' => 278, '&' => 667, "'" => 191, '(' => 333, ')' => 333, ':' => 278];
    foreach (range('a', 'z') as $ch) $w[$ch] = 500;
    foreach (range('0', '9') as $ch) $w[$ch] = 556;
    foreach (range('A', 'Z') as $ch) $w[$ch] = 667;
    $w = array_merge($w, ['a'=>556,'b'=>556,'c'=>500,'d'=>556,'e'=>556,'f'=>278,'g'=>556,'h'=>556,'i'=>222,'j'=>222,'k'=>500,'l'=>222,'m'=>833,'n'=>556,'o'=>556,'p'=>556,'q'=>556,'r'=>333,'s'=>500,'t'=>278,'u'=>556,'v'=>500,'w'=>722,'x'=>500,'y'=>500,'z'=>500,'J'=>500,'I'=>278,'W'=>944,'M'=>833]);
  }
  $sum = 0.0;
  $len = strlen($value);
  for ($i = 0; $i < $len; $i++) $sum += $w[$value[$i]] ?? 556;
  return $sum * $size / 1000;
}
function wrapText(string $value, float $maxWidth, int $size): array {
  $lines = [];
  $current = '';
  foreach (explode(' ', $value) as $word) {
    $candidate = $current === '' ? $word : $current . ' ' . $word;
    if ($current !== '' && textWidth($candidate, $size) > $maxWidth) {
      $lines[] = $current;
      $current = $word;
    } else {
      $current = $candidate;
    }
  }
  if ($current !== '') $lines[] = $current;
  return $lines;
}
function paragraph(float $x, float $y, int $size, string $value, float $maxWidth, string $font = 'F1', string $color = '0.08 0.16 0.27', float $leading = 16): string {
  $out = '';
  foreach (wrapText($value, $maxWidth, $size) as $i => $line) {
    $out .= text($x, $y - ($i * $leading), $size, $line, $font, $color);
  }
  return $out;
}
function line(float $x1, float $y1, float $x2, float $y2): string {
  return "0.82 0.87 0.94 RG 0.7 w $x1 $y1 m $x2 $y2 l S\n";
}

$stream = "0.05 0.13 0.24 rg 0 642 612 150 re f\n0.74 1 0.18 rg 50 680 5 72 re f\n";
$stream .= text(75, 735, 27, $name, 'F2', '1 1 1');
$stream .= text(75, 710, 12, $role, 'F1', '0.72 0.82 0.94');
$stream .= text(75, 674, 9, 'QUALITY ASSURANCE  /  BACKEND  /  CYBERSECURITY', 'F2', '0.74 1 0.18');

$stream .= text(50, 610, 9, 'PROFILE', 'F2', '0.18 0.44 0.88') . line(50, 600, 562, 600);
$stream .= paragraph(50, 578, 9, 'Software Quality Assurance professional with a foundation in backend development and cybersecurity. Focused on functional testing, API testing, clear defect reporting, and building reliable digital products with teams.', 150, 'F1', '0.08 0.16 0.27', 14);

$stream .= text(50, 480, 9, 'SKILLS AND TOOLS', 'F2', '0.18 0.44 0.88') . line(50, 470, 205, 470);
$skills = ['Manual Testing', 'API Testing', 'Test Case Design', 'SDLC', 'Postman', 'Recable', 'Git', 'Automation with Appium', 'Android Studio', 'Backend Development', 'Cybersecurity'];
$y = 448;
foreach ($skills as $skill) {
  $stream .= "0.18 0.44 0.88 rg 50 " . ($y - 2) . " 4 4 re f\n" . text(62, $y - 1, 9, $skill);
  $y -= 18;
}
$stream .= text(50, 235, 9, 'CONTACT', 'F2', '0.18 0.44 0.88') . line(50, 225, 205, 225);
$stream .= text(50, 203, 9, $email) . text(50, 185, 8, $linkedin) . text(50, 169, 8, $instagram);

$stream .= text(235, 610, 9, 'EXPERIENCE', 'F2', '0.18 0.44 0.88') . line(235, 600, 562, 600);
$experiences = [
  ['DEC 2026 - PRESENT', 'Software Quality Assurance Apprentice', 'PT Tiga Serangkai Inti Corpora', 'Software testing, defect documentation, and quality collaboration across teams.'],
  ['SEP 2025 - JUL 2026', 'Backend Developer Intern', 'PT Tiga Serangkai Inti Corpora', 'Built backend web system for annual campus work plans and budget management.'],
  ['MAR - AUG 2025', 'Software Tester Intern', 'PT Tiga Serangkai Inti Corpora', 'Created test scenarios, tested features, and documented software defects.'],
  ['SEP 2024 - JAN 2025', 'Cyber Security MSIB', 'PT Bisa AI Academy', 'Strengthened cybersecurity fundamentals and systematic risk analysis.']
];
$y = 578;
foreach ($experiences as $experience) {
  $stream .= text(235, $y, 8, $experience[0], 'F2', '0.18 0.44 0.88');
  $stream .= text(235, $y - 17, 11, $experience[1], 'F2');
  $stream .= text(235, $y - 33, 9, $experience[2], 'F1', '0.34 0.43 0.55');
  $stream .= paragraph(235, $y - 49, 9, $experience[3], 322, 'F1', '0.08 0.16 0.27', 14);
  $y -= 86;
}
$stream .= text(235, 190, 9, 'COMMUNITY AND LEADERSHIP', 'F2', '0.18 0.44 0.88') . line(235, 180, 562, 180);
$stream .= text(235, 160, 9, 'Community of Information Technology', 'F2');
$stream .= text(235, 145, 8, 'Member, Vice Chair, and Chair | 2022 - 2025', 'F1', '0.34 0.43 0.55');
$stream .= text(235, 120, 9, 'Event Organizer Pelatihan Masyarakat | June 2026 - Present');
$stream .= text(235, 104, 8, 'Social media team - UKM TSU Sport', 'F1', '0.34 0.43 0.55');

$objects = [
  '<< /Type /Catalog /Pages 2 0 R >>',
  '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
  '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
  '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
  '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>',
  '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . "endstream"
];
$pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
$offsets = [0];
foreach ($objects as $number => $object) {
  $offsets[] = strlen($pdf);
  $pdf .= ($number + 1) . " 0 obj\n" . $object . "\nendobj\n";
}
$xref = strlen($pdf);
$pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
for ($i = 1; $i <= count($objects); $i++) $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
$pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF";
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="Java-Dewangga-CV.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
