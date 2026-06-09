<?php
$page_title    = "Build a Masjid - Esho Desh Gori";
$project_badge = "Faith";
$project_icon  = "fas fa-mosque";
$project_color = "linear-gradient(135deg,#2d1a5c,#7c3aed)";
$project_title = "Build a Masjid";
$project_intro = "Earn continuous blessings — build a house of Allah.";
$project_image = '../assets/images/projects/mosque.webp';
$project_hero_image = '../assets/images/projects/mosque.webp';
$raised = "৳2,40,000"; $goal = "৳3,00,000"; $pct = "80";
$description = [
  "Many villages in Bangladesh lack a proper Masjid for daily prayers and Friday Jumu'ah. Worshippers pray in open fields or cramped rooms — with no protection from rain or heat.",
  "Our Build a Masjid project constructs simple, clean, durable mosques in underserved communities, giving entire villages a proper place of worship.",
  "The Prophet ﷺ said: 'Whoever builds a mosque for Allah, Allah will build for him a house in Paradise.' Your donation earns sadaqah jariyah — continuous reward every time someone prays there.",
];
$impact = [
  ["icon" => "fas fa-mosque",  "text" => "15 Masjids completed"],
  ["icon" => "fas fa-map-marker-alt","text" => "8 districts"],
  ["icon" => "fas fa-infinity","text" => "Sadaqah Jariyah"],
  ["icon" => "fas fa-users",   "text" => "Thousands praying daily"],
];
require_once '../includes/lang.php';
include '_project-template.php';
