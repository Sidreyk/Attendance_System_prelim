<?php 

class ExcuseLetter extends BaseModel {
	
    /**
     * Submit a new excuse letter
     * @param int $studentId - ID of the student submitting the excuse
     * @param string $program - Program/course name
     * @param string $reason - Reason for the excuse
     * @param string|null $attachment - File path/name for attachment (optional)
     * @return int - Returns the ID of the created excuse letter
     */
    public function submit(int $studentId, string $program, string $reason, ?string $attachment = null): int {
        $sql = "INSERT INTO excuse_letters (student_id, program, reason, attachment, status, date_submitted) 
                VALUES (:student_id, :program, :reason, :attachment, 'Pending', NOW())";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':student_id', $studentId, PDO::PARAM_INT);
        $stmt->bindParam(':program', $program, PDO::PARAM_STR);
        $stmt->bindParam(':reason', $reason, PDO::PARAM_STR);
        $stmt->bindParam(':attachment', $attachment, PDO::PARAM_STR);
        
        if (!$stmt->execute()) {
            throw new RuntimeException('Failed to submit excuse letter');
        }
        
        return (int) $this->db->lastInsertId();
    }
    
    /**
     * Get all excuse letters for a specific student
     * @param int $studentId - ID of the student
     * @return array - Array of excuse letters
     */
    public function getByStudentId(int $studentId): array {
        $sql = "SELECT el.*, u.username 
                FROM excuse_letters el 
                JOIN users u ON el.student_id = u.id 
                WHERE el.student_id = :student_id 
                ORDER BY el.date_submitted DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':student_id', $studentId, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get all excuse letters (for admin view)
     * @param string|null $status - Filter by status (optional)
     * @return array - Array of all excuse letters
     */
    public function getAllExcuseLetters(?string $status = null): array {
        $sql = "SELECT el.*, u.username, u.course, u.year_level 
                FROM excuse_letters el 
                JOIN users u ON el.student_id = u.id";
        
        if ($status) {
            $sql .= " WHERE el.status = :status";
        }
        
        $sql .= " ORDER BY el.date_submitted DESC";
        
        $stmt = $this->db->prepare($sql);
        
        if ($status) {
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Update the status of an excuse letter (for admin approval/rejection)
     * @param int $excuseId - ID of the excuse letter
     * @param string $status - New status ('Approved' or 'Rejected')
     * @return bool - Returns true if update was successful
     */
    public function updateStatus(int $excuseId, string $status): bool {
        // Validate status
        if (!in_array($status, ['Pending', 'Approved', 'Rejected'])) {
            throw new InvalidArgumentException('Invalid status. Must be Pending, Approved, or Rejected');
        }
        
        $sql = "UPDATE excuse_letters 
                SET status = :status 
                WHERE id = :excuse_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->bindParam(':excuse_id', $excuseId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Get a specific excuse letter by ID
     * @param int $excuseId - ID of the excuse letter
     * @return array|null - Returns excuse letter data or null if not found
     */
    public function getById(int $excuseId): ?array {
        $sql = "SELECT el.*, u.username, u.course, u.year_level 
                FROM excuse_letters el 
                JOIN users u ON el.student_id = u.id 
                WHERE el.id = :excuse_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':excuse_id', $excuseId, PDO::PARAM_INT);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result ?: null;
    }
    
    /**
     * Get count of excuse letters by status
     * @return array - Returns count array with status as key
     */
    public function getStatusCounts(): array {
        $sql = "SELECT status, COUNT(*) as count 
                FROM excuse_letters 
                GROUP BY status";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        $counts = ['Pending' => 0, 'Approved' => 0, 'Rejected' => 0];
        
        while ($row = $stmt->fetch()) {
            $counts[$row['status']] = (int) $row['count'];
        }
        
        return $counts;
    }
    
    /**
     * Delete an excuse letter (if needed)
     * @param int $excuseId - ID of the excuse letter to delete
     * @return bool - Returns true if deletion was successful
     */
    public function delete(int $excuseId): bool {
        $sql = "DELETE FROM excuse_letters WHERE id = :excuse_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':excuse_id', $excuseId, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}

?>