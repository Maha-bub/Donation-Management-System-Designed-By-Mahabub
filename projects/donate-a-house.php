<?php
$page_title    = "Donate a House - Esho Desh Gori";
$project_badge = "Shelter";
$project_icon  = "fas fa-house";
$project_color = "linear-gradient(135deg,#4a1a0a,#c06520)";
$project_title = "Donate a House";
$project_intro = "A home is the foundation of a dignified life.";
$project_image = '../assets/images/projects/house-donate.webp';
$project_hero_image = '../assets/images/projects/house-donate.webp';
$raised = "৳96,000"; $goal = "৳2,00,000"; $pct = "48";
$description = [
  "Thousands of families in Bangladesh live in makeshift shelters made of plastic sheets and bamboo — vulnerable to rain, winter cold, and seasonal floods.",
  "We build simple, durable one-room homes for homeless and extreme-poor families selected through our community assessment process. Each home costs approximately ৳2,00,000 and provides safe shelter for decades.",
  "A single donation of ৳2,00,000 — or collective donations adding up to that amount — puts a roof over an entire family's head permanently.",
];
$impact = [
  ["icon" => "fas fa-house",  "text" => "50+ homes built"],
  ["icon" => "fas fa-users",  "text" => "200+ people sheltered"],
  ["icon" => "fas fa-hammer", "text" => "Durable construction"],
  ["icon" => "fas fa-heart",  "text" => "Dignity restored"],
];
require_once '../includes/lang.php';
include '_project-template.php';
