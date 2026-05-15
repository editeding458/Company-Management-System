<?php 

function get_all_users($conn){
    $sql = "SELECT * FROM users WHERE role = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute(["employee"]);

    return $stmt->rowCount() > 0 ? $stmt->fetchAll() : [];
}

function insert_user($conn, $data){
    // First check if email or username already exists
    $check_sql = "SELECT id FROM users WHERE email = ? OR username = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->execute([$data[3], $data[1]]); // email is at index 3, username at index 1
    
    if ($check_stmt->rowCount() > 0) {
        return false; // Email or username already exists
    }

    $sql = "INSERT INTO users (full_name, username, password, email, role) VALUES(?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($data);
}

function update_user($conn, $data){
    $sql = "UPDATE users SET full_name=?, username=?, password=?, role=? WHERE id=? AND role=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($data);
}

function delete_user($conn, $data){
    $sql = "DELETE FROM users WHERE id=? AND role=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($data);
}

function get_user_by_id($conn, $id){
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->rowCount() > 0 ? $stmt->fetch() : null;
}

function update_profile($conn, $data){
    $sql = "UPDATE users SET full_name=?, password=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($data);
}

function count_users($conn){
    $sql = "SELECT COUNT(id) as user_count FROM users WHERE role='employee'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetch();
    
    return $result['user_count'];
}