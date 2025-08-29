    public function updateStudent($id, $data) {
        return $this->update($this->table, $id, $data);
    }
    public function deleteStudent($id) {
        return $this->delete($this->table, $id);
    }
}
// Attendance.php
// Attendance class inherits Database and uses CRUD methods for 'attendance' table
class Attendance extends Database {
    private $table = 'attendance';
    public function createAttendance($data) {
        return $this->create($this->table, $data);
    }
    public function getAllAttendance() {
        return $this->readAll($this->table);
    }
    public function getAttendance($id) {
        return $this->readOne($this->table, $id);
    }
    public function updateAttendance($id, $data) {
        return $this->update($this->table, $id, $data);
    }
    public function deleteAttendance($id) {
        return $this->delete($this->table, $id);
    }
}
?>