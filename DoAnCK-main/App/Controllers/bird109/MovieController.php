<?php

class MovieController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // index(): Lấy danh sách phim ra trang chủ
    public function index() {
        try {
            // Gọi SP đã có
            $stmt = $this->db->query("CALL sp_GetAllMovies()");
            $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stmt->closeCursor(); // Quan trọng: Đóng cursor để gọi được SP tiếp theo nếu cần

            return $movies; 
            // Sau đó bạn include view: include '../../views/home.php';
        } catch (PDOException $e) {
            error_log("Error in MovieController@index: " . $e->getMessage());
            return [];
        }
    }

    // showDetail($id): Nhận ID từ URL và lấy chi tiết
    public function showDetail($id) {
        try {
            // Dùng Query JOIN để lấy thông tin từ nhiều bảng (như yêu cầu Task 5)
            $sql = "SELECT m.*, s.Studio_Name, d.Director_Name 
                    FROM tbl_movie m
                    LEFT JOIN tbl_studio s ON m.Studio_ID = s.Studio_ID
                    LEFT JOIN tbl_director d ON m.Director_ID = d.Director_ID
                    WHERE m.Movie_ID = ?";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([intval($id)]);
            $movie = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$movie) {
                // Xử lý nếu không tìm thấy ID (tránh lỗi màn hình trắng)
                return null;
            }

            return $movie;
        } catch (PDOException $e) {
            error_log("Error in MovieController@showDetail: " . $e->getMessage());
            return null;
        }
    }
}

