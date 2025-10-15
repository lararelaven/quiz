<?php
// Anslut till databasen
require_once 'config.php';

// Skapa en lärarkonto
function create_teacher($username, $password) {
    global $conn;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'teacher')");
    $stmt->bind_param("ss", $username, $hashed_password);
    
    if ($stmt->execute()) {
        echo "Lärarkonto skapat: $username<br>";
    } else {
        echo "Fel vid skapande av lärarkonto: " . $conn->error . "<br>";
    }
}

// Skapa en elevgrupp med konto
function create_student_group($group_name, $username, $password) {
    global $conn;
    
    // Skapa grupp
    $stmt = $conn->prepare("INSERT INTO groups (name) VALUES (?)");
    $stmt->bind_param("s", $group_name);
    
    if ($stmt->execute()) {
        $group_id = $conn->insert_id;
        echo "Grupp skapad: $group_name<br>";
        
        // Skapa användarkonto för gruppen
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role, group_id) VALUES (?, ?, 'student', ?)");
        $stmt->bind_param("ssi", $username, $hashed_password, $group_id);
        
        if ($stmt->execute()) {
            echo "Elevkonto skapat för grupp $group_name: $username<br>";
        } else {
            echo "Fel vid skapande av elevkonto: " . $conn->error . "<br>";
        }
    } else {
        echo "Fel vid skapande av grupp: " . $conn->error . "<br>";
    }
}

// Skapa lärarkonto
create_teacher("teacher", "teacher123");

// Skapa några testgrupper
create_student_group("Grupp 1", "grupp1", "password1");
create_student_group("Grupp 2", "grupp2", "password2");
create_student_group("Grupp 3", "grupp3", "password3");

echo "<br>Setup completed! Du kan nu logga in med:<br>";
echo "Lärare: username='teacher', password='teacher123'<br>";
echo "Grupp 1: username='grupp1', password='password1'<br>";
?>