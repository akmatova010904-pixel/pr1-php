<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $photoPath = "";
    if (!empty($_FILES["photo"]["name"])) {
        $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
        $photoPath = $uploadDir . $fileName;
        if (!move_uploaded_file($_FILES["photo"]["tmp_name"], $photoPath)) {
            echo "Ошибка загрузки файла!";
            exit;
        }
    }

    $profile = [
        "name" => htmlspecialchars($_POST["name"]),
        "photo" => $photoPath,
        "age" => htmlspecialchars($_POST["age"]),
        "city" => htmlspecialchars($_POST["city"]),
        "email" => htmlspecialchars($_POST["email"]),
        "language" => htmlspecialchars($_POST["language"]),
        "experience" => htmlspecialchars($_POST["experience"])
    ];

    if (!isset($_SESSION["profiles"])) $_SESSION["profiles"] = [];

    $_SESSION["profiles"][] = $profile;

    header("Location: index.php");
    exit;
}



