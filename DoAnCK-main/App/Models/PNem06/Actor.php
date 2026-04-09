<?php
require_once  'Config/database.php';

class Actor {
    private $conn;
    private $id;
    private $name;
    private $info;
    
    public function __construct(){
        $this->conn = Database::getInstance()->getConnection();
    }
    
    public function setActor($id,$name,$info){
        $this->id = $id;
        $this->name = $name;
        $this->info = $info;
    }
    
    public function getId(){
        return $this->id;
    }
    
    public function getName(){
        return $this->name;
    }
    
    public function getInfo(){
        return $this->info;
    }
    
    // SP: Lấy diễn viên theo Movie + xử lý many-many 
    public function getActorsByMovie($movie_id){
        try {
            if (!isset($movie_id) || !is_numeric($movie_id)) {
                return [];
            }
            $movie_id = (int)$movie_id;
            $sql = "CALL sp_GetActorsByMovie(:movie_id)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':movie_id', $movie_id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_OBJ);
            $stmt->closeCursor();
            
            // XỬ LÝ MANY-MANY (group dữ liệu)
            $result = [];
            foreach ($data as $row) {
                $actorId = $row->Actor_ID;
                if (!isset($result[$actorId])) {
                    $result[$actorId] = [
                        'Actor_ID' => $row->Actor_ID,
                        'Actor_Name' => $row->Actor_Name,
                        'Actor_Info' => $row->Actor_Info,
                        'Actor_Social' => $row->Actor_Social,
                        'movies' => []
                    ];
                }
                if (isset($row->Movie_ID)) {
                    $result[$actorId]['movies'][] = $row->Movie_ID;
                }
            }
            return array_values($result);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [];
        }
    }
    
    // SP: Top diễn viên theo giải thưởng
    public function getTopActorsByAwards(){
        try {
            $sql = "CALL sp_TopActorsByAwards()";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_OBJ);
            $stmt->closeCursor();
            return $data ?: [];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return [];
        }
    }
    
    /**
     * Lấy danh sách diễn viên phân trang - MỚI THÊM
     */
    public function getActorsPaginated($offset, $limit) {
        try {
            $sql = "SELECT * FROM tbl_actor ORDER BY Actor_Name ASC LIMIT :limit OFFSET :offset";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Actor getActorsPaginated: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Đếm tổng số diễn viên - MỚI THÊM
     */
    public function getTotalActors() {
        try {
            $sql = "SELECT COUNT(*) as total FROM tbl_actor";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_OBJ);
            return $result->total ?? 0;
        } catch (PDOException $e) {
            error_log("Actor getTotalActors: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Lấy phim theo Actor_ID - MỚI THÊM
     */
    public function getMoviesByActor($actor_id) {
        try {
            $sql = "SELECT m.* FROM tbl_movie m 
                    JOIN tbl_actor_movie am ON m.Movie_ID = am.Movie_ID 
                    WHERE am.Actor_ID = :actor_id 
                    LIMIT 12";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':actor_id', $actor_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Actor getMoviesByActor: " . $e->getMessage());
            return [];
        }
    }
}
?>