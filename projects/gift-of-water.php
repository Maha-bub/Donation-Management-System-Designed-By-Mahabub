<?php
$page_title    = "Gift of Water - Esho Desh Gori";
$project_badge = "Water";
$project_icon  = "fas fa-droplet";
$project_color = "linear-gradient(135deg,#0c3d4a,#0891b2)";
$project_title = "Tubewell / Gift of Water";
$project_intro = "Clean water is life — help us give it freely.";
$project_image = '../assets/images/projects/tubweel.jpg';
$project_hero_image = '../assets/images/projects/tubwell.jpg';
$raised = "৳45,000"; $goal = "৳50,000"; $pct = "90";
$description = [
  "Millions of Bangladeshis still lack access to safe drinking water. Waterborne diseases like typhoid and cholera claim thousands of lives every year — especially children under five.",
  "Installing a single deep tubewell provides clean water for an entire village of 150–200 people for over 20 years. The total cost is as low as ৳25,000.",
  "This is one of the most impactful donations possible — a small one-time gift that gives life, health, and hope every single day for two decades.",
];
$impact = [
  ["icon" => "fas fa-droplet",       "text" => "80+ tubewells installed"],
  ["icon" => "fas fa-users",         "text" => "15,000+ people served"],
  ["icon" => "fas fa-child",         "text" => "Child mortality reduced"],
  ["icon" => "fas fa-infinity",      "text" => "20+ years of clean water"],
];
require_once '../includes/lang.php';
include '_project-template.php';
