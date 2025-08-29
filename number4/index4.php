<?php

// Include the database connection file
require_once 'db.php'; // This makes the $pdo object available globally

// -----------------------------------------------------------------------------

/**
 * Superclass for database interactions using PDO.
 * Handles the actual CRUD operations.
 */
class Database {
    // Protected PDO object, accessible by inheriting classes.
    protected PDO $pdo;

    // Constructor gets the PDO object from the global scope.
    public function __construct(PDO $pdoInstance) {
        $this->pdo = $pdoInstance;
        $this->createTables(); // Ensure tables exist
    }

    // Creates necessary tables if they don't exist.
    private function createTables(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS students (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) UNIQUE NOT NULL
            );

            CREATE TABLE IF NOT EXISTS attendance (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                date DATE NOT NULL,
                status VARCHAR(50) NOT NULL, // e.g., 'Present', 'Absent', 'Late'
                FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
            );
        ");
    }

    // Generic method to insert a new record into a table.
    //
    // @param string $table The name of the table.
    // @param array $data An associative array of column_name => value.
    // @return int The ID of the last inserted row.
    public function create(string $table, array $data): int {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($data);
        return (int)$this->pdo->lastInsertId();
    }

    // Generic method to read records from a table.
    //
    // @param string $table The name of the table.
    // @param string|null $condition An optional WHERE clause (e.g., "id = :id").
    // @param array|null $params An associative array of parameters for the condition.
    // @return array An array of associative arrays representing the fetched rows.
    public function read(string $table, ?string $condition = null, ?array $params = null): array {
        $sql = "SELECT * FROM {$table}";
        if ($condition) {
            $sql .= " WHERE {$condition}";
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Generic method to update existing records in a table.
    //
    // @param string $table The name of the table.
    // @param array $data An associative array of column_name => new_value.
    // @param string $condition The WHERE clause to identify rows to update (e.g., "id = :id").
    // @param array $params An associative array of parameters for the condition.
    // @return int The number of affected rows.
    public function update(string $table, array $data, string $condition, array $params): int {
        $setClauses = [];
        foreach ($data as $column => $value) {
            $setClauses[] = "{$column} = :{$column}";
        }
        $setClause = implode(', ', $setClauses);
        $sql = "UPDATE {$table} SET {$setClause} WHERE {$condition}";
        $stmt = $this->pdo->prepare($sql);
        // Merge data for SET clause with parameters for WHERE clause
        $stmt->execute(array_merge($data, $params));
        return $stmt->rowCount();
    }

    // Generic method to delete records from a table.
    //
    // @param string $table The name of the table.
    // @param string $condition The WHERE clause to identify rows to delete (e.g., "id = :id").
    // @param array $params An associative array of parameters for the condition.
    // @return int The number of affected rows.
    public function delete(string $table, string $condition, array $params): int {
        $sql = "DELETE FROM {$table} WHERE {$condition}";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}

// -----------------------------------------------------------------------------

/**
 * Represents a Student and inherits CRUD operations from the Database class.
 */
class Student extends Database {
    // Constructor passes the global $pdo instance to the parent Database constructor.
    public function __construct(PDO $pdoInstance) {
        parent::__construct($pdoInstance);
    }

    // Adds a new student record.
    //
    // @param string $name The student's name.
    // @param string $email The student's email (must be unique).
    // @return int The ID of the newly created student.
    public function addStudent(string $name, string $email): int {
        return $this->create('students', ['name' => $name, 'email' => $email]);
    }

    // Retrieves student records.
    //
    // @param int|null $id Optional student ID to fetch a specific student.
    // @return array An array of student records.
    public function getStudents(?int $id = null): array {
        if ($id) {
            return $this->read('students', 'id = :id', ['id' => $id]);
        }
        return $this->read('students');
    }

    // Updates an existing student record.
    //
    // @param int $id The ID of the student to update.
    // @param string $name The new name.
    // @param string $email The new email.
    // @return int The number of affected rows.
    public function updateStudent(int $id, string $name, string $email): int {
        $data = ['name' => $name, 'email' => $email];
        return $this->update('students', $data, 'id = :id', ['id' => $id]);
    }

    // Deletes a student record.
    //
    // @param int $id The ID of the student to delete.
    // @return int The number of affected rows.
    public function deleteStudent(int $id): int {
        return $this->delete('students', 'id = :id', ['id' => $id]);
    }
}

// -----------------------------------------------------------------------------

/**
 * Represents an Attendance record and inherits CRUD operations from the Database class.
 */
class Attendance extends Database {
    // Constructor passes the global $pdo instance to the parent Database constructor.
    public function __construct(PDO $pdoInstance) {
        parent::__construct($pdoInstance);
    }

    // Adds a new attendance record.
    //
    // @param int $studentId The ID of the student.
    // @param string $date The date of attendance (e.g., 'YYYY-MM-DD').
    // @param string $status The attendance status (e.g., 'Present', 'Absent', 'Late').
    // @return int The ID of the newly created attendance record.
    public function addAttendance(int $studentId, string $date, string $status): int {
        return $this->create('attendance', ['student_id' => $studentId, 'date' => $date, 'status' => $status]);
    }

    // Retrieves attendance records.
    //
    // @param int|null $id Optional attendance ID to fetch a specific record.
    // @param int|null $studentId Optional student ID to fetch records for a specific student.
    // @return array An array of attendance records.
    public function getAttendanceRecords(?int $id = null, ?int $studentId = null): array {
        $condition = '';
        $params = [];

        if ($id) {
            $condition = 'id = :id';
            $params['id'] = $id;
        } elseif ($studentId) {
            $condition = 'student_id = :student_id';
            $params['student_id'] = $studentId;
        }

        return $this->read('attendance', $condition, $params);
    }

    // Updates an existing attendance record.
    //
    // @param int $id The ID of the attendance record to update.
    // @param int $studentId The new student ID.
    // @param string $date The new date.
    // @param string $status The new status.
    // @return int The number of affected rows.
    public function updateAttendance(int $id, int $studentId, string $date, string $status): int {
        $data = ['student_id' => $studentId, 'date' => $date, 'status' => $status];
        return $this->update('attendance', $data, 'id = :id', ['id' => $id]);
    }

    // Deletes an attendance record.
    //
    // @param int $id The ID of the attendance record to delete.
    // @return int The number of affected rows.
    public function deleteAttendance(int $id): int {
        return $this->delete('attendance', 'id = :id', ['id' => $id]);
    }
}

// -----------------------------------------------------------------------------
// HTML TEMPLATE AND REQUEST HANDLING
// -----------------------------------------------------------------------------

// Initialize Student and Attendance objects, passing the global $pdo instance
$studentObj = new Student($pdo);
$attendanceObj = new Attendance($pdo);

$message = '';
$editStudent = null;
$editAttendance = null;

// Handle Student Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_action'])) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $studentId = (int)($_POST['student_id'] ?? 0);

    if ($_POST['student_action'] === 'add_student') {
        if (!empty($name) && !empty($email)) {
            try {
                $studentObj->addStudent($name, $email);
                $message = "Student '{$name}' added successfully!";
            } catch (PDOException $e) {
                // MySQL unique constraint violation error code
                if ($e->getCode() == 23000 || $e->getCode() == 1062) {
                    $message = "Error: Email '{$email}' already exists. Please use a unique email.";
                } else {
                    $message = "Error adding student: " . $e->getMessage();
                }
            }
        } else {
            $message = "Please fill in all student fields.";
        }
    } elseif ($_POST['student_action'] === 'update_student') {
        if ($studentId > 0 && !empty($name) && !empty($email)) {
            try {
                $studentObj->updateStudent($studentId, $name, $email);
                $message = "Student ID {$studentId} updated successfully!";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000 || $e->getCode() == 1062) {
                    $message = "Error: Email '{$email}' already exists. Please use a unique email.";
                } else {
                    $message = "Error updating student: " . $e->getMessage();
                }
            }
        } else {
            $message = "Error updating student: Invalid data.";
        }
    }
}

// Handle Student GET actions (edit/delete)
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'edit_student' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $students = $studentObj->getStudents($id);
        if (!empty($students)) {
            $editStudent = $students[0];
        }
    } elseif ($_GET['action'] === 'delete_student' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $studentObj->deleteStudent($id);
        $message = "Student ID {$id} deleted successfully!";
    }
}

// Handle Attendance Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance_action'])) {
    $studentId = (int)($_POST['att_student_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $status = $_POST['status'] ?? '';
    $attendanceId = (int)($_POST['attendance_id'] ?? 0);

    // Basic validation for student_id: Check if student exists
    $studentExists = !empty($studentObj->getStudents($studentId));
    if (!$studentExists && $studentId > 0) {
         $message = "Error: Student with ID {$studentId} does not exist.";
    } elseif ($_POST['attendance_action'] === 'add_attendance') {
        if ($studentId > 0 && !empty($date) && !empty($status)) {
            $attendanceObj->addAttendance($studentId, $date, $status);
            $message = "Attendance added successfully for Student ID {$studentId}!";
        } else {
            $message = "Please fill in all attendance fields.";
        }
    } elseif ($_POST['attendance_action'] === 'update_attendance') {
        if ($attendanceId > 0 && $studentId > 0 && !empty($date) && !empty($status)) {
            $attendanceObj->updateAttendance($attendanceId, $studentId, $date, $status);
            $message = "Attendance ID {$attendanceId} updated successfully!";
        } else {
            $message = "Error updating attendance: Invalid data.";
        }
    }
}

// Handle Attendance GET actions (edit/delete)
if (isset($_GET['action'])) {
    if ($_GET['action'] === 'edit_attendance' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $records = $attendanceObj->getAttendanceRecords($id);
        if (!empty($records)) {
            $editAttendance = $records[0];
        }
    } elseif ($_GET['action'] === 'delete_attendance' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $attendanceObj->deleteAttendance($id);
        $message = "Attendance ID {$id} deleted successfully!";
    }
}

// Fetch all students and attendance records to display
$students = $studentObj->getStudents();
$attendanceRecords = $attendanceObj->getAttendanceRecords();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: "Inter", sans-serif; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 1rem; }
        .form-group { margin-bottom: 1rem; }
        .form-control {
            border: 1px solid #ccc;
            padding: 0.5rem;
            border-radius: 0.375rem;
            width: 100%;
        }
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-primary { background-color: #3b82f6; color: white; border: none; }
        .btn-danger { background-color: #ef4444; color: white; border: none; }
        .btn-success { background-color: #22c55e; color: white; border: none;}
        .table-auto { width: 100%; border-collapse: collapse; }
        .table-auto th, .table-auto td { border: 1px solid #e5e7eb; padding: 0.75rem; text-align: left; }
        .message { padding: 0.75rem; border-radius: 0.375rem; margin-bottom: 1rem; }
        .message.success { background-color: #d1fae5; color: #065f46; }
        .message.error { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="container bg-white shadow-lg rounded-lg">
        <h1 class="text-3xl font-bold text-center mb-6 text-gray-900">Student & Attendance CRUD App</h1>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo strpos($message, 'Error') === 0 ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Student Form -->
        <div class="mb-10 p-6 bg-blue-50 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold mb-4 text-blue-800">
                <?php echo $editStudent ? 'Edit Student' : 'Add New Student'; ?>
            </h2>
            <form method="POST" action="index.php">
                <?php if ($editStudent): ?>
                    <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($editStudent['id']); ?>">
                    <input type="hidden" name="student_action" value="update_student">
                <?php else: ?>
                    <input type="hidden" name="student_action" value="add_student">
                <?php endif; ?>

                <div class="form-group">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
                    <input type="text" id="name" name="name" class="form-control focus:ring-blue-500 focus:border-blue-500 rounded-md"
                           value="<?php echo htmlspecialchars($editStudent['name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
                    <input type="email" id="email" name="email" class="form-control focus:ring-blue-500 focus:border-blue-500 rounded-md"
                           value="<?php echo htmlspecialchars($editStudent['email'] ?? ''); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary mt-2 hover:bg-blue-600">
                    <?php echo $editStudent ? 'Update Student' : 'Add Student'; ?>
                </button>
                <?php if ($editStudent): ?>
                    <a href="index.php" class="btn btn-secondary bg-gray-300 text-gray-800 ml-2 hover:bg-gray-400">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <hr class="my-8 border-gray-300">

        <!-- Students List -->
        <div class="mb-10">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">Students</h2>
            <?php if (empty($students)): ?>
                <p class="text-gray-600">No students found.</p>
            <?php else: ?>
                <div class="overflow-x-auto rounded-lg shadow">
                    <table class="table-auto min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">ID</th>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">Name</th>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">Email</th>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?php echo htmlspecialchars($student['id']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td class="py-3 px-4 text-sm whitespace-nowrap">
                                        <a href="index.php?action=edit_student&id=<?php echo htmlspecialchars($student['id']); ?>"
                                           class="btn btn-success text-xs inline-block mr-2 hover:bg-green-600">Edit</a>
                                        <a href="index.php?action=delete_student&id=<?php echo htmlspecialchars($student['id']); ?>"
                                           class="btn btn-danger text-xs inline-block hover:bg-red-600"
                                           onclick="return confirm('Are you sure you want to delete this student and all associated attendance records?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <hr class="my-8 border-gray-300">

        <!-- Attendance Form -->
        <div class="mb-10 p-6 bg-green-50 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold mb-4 text-green-800">
                <?php echo $editAttendance ? 'Edit Attendance' : 'Add New Attendance Record'; ?>
            </h2>
            <form method="POST" action="index.php">
                <?php if ($editAttendance): ?>
                    <input type="hidden" name="attendance_id" value="<?php echo htmlspecialchars($editAttendance['id']); ?>">
                    <input type="hidden" name="attendance_action" value="update_attendance">
                <?php else: ?>
                    <input type="hidden" name="attendance_action" value="add_attendance">
                <?php endif; ?>

                <div class="form-group">
                    <label for="att_student_id" class="block text-gray-700 text-sm font-bold mb-2">Student ID:</label>
                    <input type="number" id="att_student_id" name="att_student_id" class="form-control focus:ring-green-500 focus:border-green-500 rounded-md"
                           value="<?php echo htmlspecialchars($editAttendance['student_id'] ?? ''); ?>" required min="1">
                </div>
                <div class="form-group">
                    <label for="date" class="block text-gray-700 text-sm font-bold mb-2">Date:</label>
                    <input type="date" id="date" name="date" class="form-control focus:ring-green-500 focus:border-green-500 rounded-md"
                           value="<?php echo htmlspecialchars($editAttendance['date'] ?? date('Y-m-d')); ?>" required>
                </div>
                <div class="form-group">
                    <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
                    <select id="status" name="status" class="form-control focus:ring-green-500 focus:border-green-500 rounded-md" required>
                        <option value="Present" <?php echo (isset($editAttendance['status']) && $editAttendance['status'] === 'Present') ? 'selected' : ''; ?>>Present</option>
                        <option value="Absent" <?php echo (isset($editAttendance['status']) && $editAttendance['status'] === 'Absent') ? 'selected' : ''; ?>>Absent</option>
                        <option value="Late" <?php echo (isset($editAttendance['status']) && $editAttendance['status'] === 'Late') ? 'selected' : ''; ?>>Late</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary mt-2 bg-green-600 hover:bg-green-700">
                    <?php echo $editAttendance ? 'Update Attendance' : 'Add Attendance'; ?>
                </button>
                <?php if ($editAttendance): ?>
                    <a href="index.php" class="btn btn-secondary bg-gray-300 text-gray-800 ml-2 hover:bg-gray-400">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <hr class="my-8 border-gray-300">

        <!-- Attendance Records List -->
        <div class="mb-10">
            <h2 class="text-2xl font-semibold mb-4 text-gray-800">Attendance Records</h2>
            <?php if (empty($attendanceRecords)): ?>
                <p class="text-gray-600">No attendance records found.</p>
            <?php else: ?>
                <div class="overflow-x-auto rounded-lg shadow">
                    <table class="table-auto min-w-full bg-white">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">ID</th>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">Student ID</th>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">Date</th>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="py-3 px-4 text-sm font-medium text-gray-700 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($attendanceRecords as $record): ?>
                                <tr>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?php echo htmlspecialchars($record['id']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?php echo htmlspecialchars($record['student_id']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?php echo htmlspecialchars($record['date']); ?></td>
                                    <td class="py-3 px-4 text-sm text-gray-800"><?php echo htmlspecialchars($record['status']); ?></td>
                                    <td class="py-3 px-4 text-sm whitespace-nowrap">
                                        <a href="index.php?action=edit_attendance&id=<?php echo htmlspecialchars($record['id']); ?>"
                                           class="btn btn-success text-xs inline-block mr-2 hover:bg-green-600">Edit</a>
                                        <a href="index.php?action=delete_attendance&id=<?php echo htmlspecialchars($record['id']); ?>"
                                           class="btn btn-danger text-xs inline-block hover:bg-red-600"
                                           onclick="return confirm('Are you sure you want to delete this attendance record?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>
