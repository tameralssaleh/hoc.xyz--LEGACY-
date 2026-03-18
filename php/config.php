<?php

class DatabaseConnection {
    private $host = "localhost";
    private $user = "db_user_goes_here"; 
    private $password = "db_password_goes_here"; 
    private $dbname = "db_name_goes_here";
    private $conn;

    public function __construct() {
        $this->connect();
    }

    // Create connection
    private function connect() {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);
        // Check connection
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function get_connection() {
        return $this->conn;
    }

    public function close_connection() {
        $this->conn->close();
    }
}

function create_user_folder($base_path, $user_id, $folder_name) {
    $user_folder = $base_path . DIRECTORY_SEPARATOR . $user_id . DIRECTORY_SEPARATOR . $folder_name;
    if (!is_dir($user_folder)) {
        mkdir($user_folder, 0777, true); 
    }
    return $user_folder; 
}

function db_date_format($date) {
    $numToMonth = array(
        "01" => "January",
        "02" => "February",
        "03" => "March",
        "04" => "April",
        "05" => "May",
        "06" => "June",
        "07" => "July",
        "08" => "August",
        "09" => "September",
        "10" => "October",
        "11" => "November",
        "12" => "December"
    );

    $dateTime = explode(" ", $date);
    $date = $dateTime[0];
    $dateParts = explode("-", $date);

    $year = $dateParts[0];
    $month = $numToMonth[$dateParts[1]];
    $day = $dateParts[2];

    $formattedDateTime = $day . " " . $month . " " . $year;

    return $formattedDateTime;
}

function extension_to_language($extension) {
    $fileExtensionToLanguage = array(
        "py" => "Python",
        "java" => "Java",
        "class" => "Java Class File",
        "json" => "JSON",
        "txt" => "Text",
        "env" => "Environment Table",
        "c" => "C",
        "cpp" => "C++",
        "cs" => "C#",
        "js" => "JavaScript",
        "html" => "HTML",
        "css" => "CSS",
        "rb" => "Ruby",
        "php" => "PHP",
        "swift" => "Swift",
        "go" => "Go",
        "ts" => "TypeScript",
        "rs" => "Rust",
        "kt" => "Kotlin",
        "r" => "R",
        "pl" => "Perl",
        "sh" => "Shell",
        "sql" => "SQL",
        "dart" => "Dart",
        "scala" => "Scala",
        "lua" => "Lua"
    );

    return $fileExtensionToLanguage[$extension] ?? "Unknown Type";
}

?>