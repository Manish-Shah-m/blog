<?php
require_once __DIR__ . '/db.php';

if (!$conn->select_db("news")) {
    die("Database 'news' does not exist. Run migration first.");
}


$titles = [
    "Breaking News: Major Political Shakeup!",
    "Tech Innovations of the Year Revealed",
    "New Study Highlights Health Benefits of Coffee",
    "Sports Update: Local Team Clinches Victory",
    "Environment Alert: Rising Sea Levels",
    "Lifestyle Tips for a Healthier You",
    "Finance Report: Markets Surge Amid Optimism",
    "Scientists Discover New Species in Rainforest",
    "Athlete Sets New Record in Marathon",
    "Political Debate Draws Crowds Nationwide"
];

for ($i = 0; $i < 20; $i++) {
    $title = $titles[array_rand($titles)];
    $content = "Lorem ipsum dolor sit amet...";
    $conn->query("
        INSERT INTO posts (title, content, category_id, user_id)
        VALUES ('$title', '$content', 1, 1)
    ");
}

echo "Seeding completed successfully";
$conn->close();
