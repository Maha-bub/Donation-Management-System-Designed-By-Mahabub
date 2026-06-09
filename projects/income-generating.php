<?php
$page_title    = "Income Generating - Esho Desh Gori";
$project_badge = "Livelihood";
$project_icon  = "fas fa-seedling";
$project_color = "linear-gradient(135deg,#1a5c2e,#4caf73)";
$project_title = "Income Generating";
$project_intro = "Empowering families to build their own futures.";
$project_image = '../assets/images/projects/abd.webp';
$project_hero_image = '../assets/images/projects/abd.webp';
$raised = "৳55,000"; $goal = "৳1,00,000"; $pct = "55";
$description = [
  "Poverty is not just about money — it is about the lack of opportunity. Our Income Generating project provides low-income families with the tools, skills training, and seed funding they need to start small businesses.",
  "We have helped over 300 families launch micro-enterprises including tailoring, poultry farming, vegetable gardening, and handicrafts — breaking the cycle of dependency for good.",
  "Each family receives a starter kit worth ৳5,000–৳15,000 depending on their chosen livelihood, along with hands-on training from our field team.",
];
$impact = [
  ["icon" => "fas fa-users",        "text" => "300+ families empowered"],
  ["icon" => "fas fa-store",        "text" => "Micro-businesses launched"],
  ["icon" => "fas fa-graduation-cap","text" => "Free skills training"],
  ["icon" => "fas fa-coins",        "text" => "Seed funding provided"],
];
require_once '../includes/lang.php';
include '_project-template.php';
