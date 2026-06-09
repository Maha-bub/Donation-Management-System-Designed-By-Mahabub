<?php
$page_title    = "Donate a Quran - Esho Desh Gori";
$project_badge = "Quran";
$project_icon  = "fas fa-book-open";
$project_color = "linear-gradient(135deg,#1a1a4a,#4f46e5)";
$project_title = "Donate a Quran";
$project_intro = "Share the words of Allah — earn eternal reward.";
$project_image = '../assets/images/projects/quran.webp';
$project_hero_image = '../assets/images/projects/quran.webp';
$raised = "৳33,000"; $goal = "৳50,000"; $pct = "66";
$description = [
  "Many mosques and madrasas in rural Bangladesh desperately need Qurans. Students and worshippers share torn, incomplete copies — or have none at all.",
  "A single Quran costs just ৳300. Your donation places the words of Allah in the hands of those who need them most, earning you sadaqah jariyah with every recitation.",
  "Since our Quran project began, we have distributed over 3,000 Qurans to more than 200 mosques and 50 madrasas across Bangladesh.",
];
$impact = [
  ["icon" => "fas fa-book-open","text" => "3,000+ Qurans distributed"],
  ["icon" => "fas fa-mosque",   "text" => "200+ mosques supplied"],
  ["icon" => "fas fa-school",   "text" => "50+ madrasas helped"],
  ["icon" => "fas fa-infinity", "text" => "Ongoing reward earned"],
];
require_once '../includes/lang.php';
include '_project-template.php';
