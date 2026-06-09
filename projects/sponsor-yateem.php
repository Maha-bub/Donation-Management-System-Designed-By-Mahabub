<?php
$page_title    = "Sponsor a Yateem - Esho Desh Gori";
$project_badge = "Orphan";
$project_icon  = "fas fa-child";
$project_color = "linear-gradient(135deg,#3a1a10,#c05020)";
$project_title = "Sponsored A Yateem";
$project_intro = "Be a guardian angel for a child who has lost everything.";
$project_image = '../assets/images/projects/abd.webp';
$project_hero_image = '../assets/images/projects/abd.webp';
$raised = "৳60,000"; $goal = "৳1,00,000"; $pct = "60";
$description = [
  "The Prophet Muhammad ﷺ said: 'The one who sponsors an orphan and I will be like these two in Paradise' — holding up his index and middle fingers together.",
  "Sponsoring a Yateem covers their daily food, clothing, school fees, stationery, and basic healthcare for a full year. ৳3,000 per month changes the entire life of one child.",
  "We currently support over 200 orphaned children. Each sponsor receives regular updates, including photos, school reports, and messages from the child's guardian.",
];
$impact = [
  ["icon" => "fas fa-child",              "text" => "200+ orphans sponsored"],
  ["icon" => "fas fa-book",               "text" => "Education fully covered"],
  ["icon" => "fas fa-utensils",           "text" => "Daily meals provided"],
  ["icon" => "fas fa-star-and-crescent",  "text" => "Immense reward earned"],
];
require_once '../includes/lang.php';
include '_project-template.php';
