<?php
declare(strict_types=1);

$data = json_decode((string) @file_get_contents(__DIR__ . '/storage/portfolio.json'), true) ?: [];
$name = (string) ($data['name'] ?? 'Java Dewangga');
$role = (string) ($data['role'] ?? 'Software Quality Assurance');
$email = (string) ($data['email'] ?? '');

function cleanPdfText(string $value): string {
  $value = preg_replace('/[^\x20-\x7E]/', '', $value) ?? '';
  return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $value);
}

$lines = [
  $name,
  $role,
  'Email: ' . $email,
  '',
  'PROFILE',
  'Software Quality Assurance with experience in software testing, backend development,',
  'cybersecurity learning, and community leadership.',
  '',
  'EXPERIENCE',
  'Dec 2026 - Present | Software Quality Assurance Apprentice',
  'PT Tiga Serangkai Inti Corpora',
  'Sep 2025 - Jul 2026 | Backend Developer Intern',
  'Built a backend web system for annual campus work plans and budget management.',
  'Mar - Aug 2025 | Software Tester Intern',
  'PT Tiga Serangkai Inti Corpora',
  'Sep 2024 - Jan 2025 | Cyber Security MSIB',
  'PT Bisa AI Academy',
  '',
  'SKILLS',
  'Manual Testing | API Testing | Postman | SQL | Git | Jira | Test Case Design',
  'Backend Development | Cybersecurity | Documentation | Team Collaboration',
  '',
  'COMMUNITY',
  'Community of Information Technology - Member, Vice Chair, Chair (2022-2025)',
  'Event Organizer Pelatihan Masyarakat - June 2026 - Present'
];

$stream = "BT\n/F1 20 Tf\n50 760 Td\n";
foreach ($lines as $index => $line) {
  $size = $index === 0 ? 20 : ($index === 1 ? 12 : 10);
  $stream .= '/' . ($index === 0 ? 'F1' : 'F1') . " $size Tf\n(" . cleanPdfText($line) . ") Tj\n0 -" . ($index === 0 ? 28 : 16) . " Td\n";
}
$stream .= "ET\n";

$objects = [
  '<< /Type /Catalog /Pages 2 0 R >>',
  '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
  '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
  '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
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
